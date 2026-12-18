<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\ConferenceMailer;
use App\Services\PaymentGatewayService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ParticipantPaymentController extends Controller
{
    public function __construct(private PaymentGatewayService $gatewayService) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $requireApproval = Setting::getValue('require_approval_for_payment', '0') === '1';
        $approvedAbstract = $user->abstracts()->where('status', 'approved')->latest()->first();
        $canPay = ! $requireApproval || (bool) $approvedAbstract;

        return view('participant.payments.index', [
            'user' => $user,
            'categoryInfo' => $user->categoryInfo(),
            'payments' => $user->payments()->latest()->get(),
            'approvedAbstract' => $approvedAbstract,
            'canPay' => $canPay,
            'requireApproval' => $requireApproval,
            'paystackEnabled' => Setting::getValue('paystack_enabled', '1') === '1',
            'zainpayEnabled' => Setting::getValue('zainpay_enabled', '1') === '1',
            'bankEnabled' => Setting::getValue('bank_transfer_enabled', '1') === '1',
        ]);
    }

    public function initiate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'gateway' => ['required', 'in:paystack,zainpay,bank_transfer'],
            'bank_reference' => ['nullable', 'string', 'max:120'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $user = $request->user();
        $requireApproval = Setting::getValue('require_approval_for_payment', '0') === '1';
        $approvedAbstract = $user->abstracts()->where('status', 'approved')->latest()->first();

        if ($requireApproval && ! $approvedAbstract) {
            return back()->with('error', 'Your abstract must be approved before making payment.');
        }

        $cat = $user->categoryInfo();
        $reference = 'FES-PAY-' . strtoupper(Str::random(8));

        if ($validated['gateway'] === 'bank_transfer') {
            $proofPath = $request->hasFile('proof')
                ? $request->file('proof')->store('payment-proofs', 'public')
                : null;

            $user->payments()->create([
                'abstract_submission_id' => $approvedAbstract?->id,
                'reference' => $reference,
                'gateway' => 'bank_transfer',
                'gateway_reference' => $validated['bank_reference'] ?? null,
                'category' => $user->participant_category,
                'currency' => $cat['currency'],
                'amount' => $cat['amount'],
                'status' => 'awaiting_verification',
                'proof_path' => $proofPath,
                'notes' => 'Submitted bank transfer proof for admin verification.',
            ]);

            return redirect()->route('participant.payments.index')
                ->with('success', "Bank transfer submission received (Ref: {$reference}). An administrator will verify your payment shortly.");
        }

        $payment = $user->payments()->create([
            'abstract_submission_id' => $approvedAbstract?->id,
            'reference' => $reference,
            'gateway' => $validated['gateway'],
            'category' => $user->participant_category,
            'currency' => $cat['currency'],
            'amount' => $cat['amount'],
            'status' => 'pending',
        ]);

        if ($validated['gateway'] === 'paystack') {
            $result = $this->gatewayService->initializePaystack($payment, $user, route('participant.payments.callback.paystack'));
            if ($result['ok']) {
                return redirect()->away($result['authorization_url']);
            }

            return redirect()->route('participant.payments.sandbox', $payment)->with('warning', $result['message']);
        }

        $result = $this->gatewayService->initializeZainpay($payment, $user, route('participant.payments.callback.zainpay', ['reference' => $payment->reference]));
        if ($result['ok']) {
            return redirect()->away($result['authorization_url']);
        }

        return redirect()->route('participant.payments.sandbox', $payment)->with('warning', $result['message']);
    }

    public function paystackCallback(Request $request): RedirectResponse
    {
        $reference = (string) $request->query('reference', $request->query('trxref', ''));
        $payment = Payment::where('reference', $reference)->where('user_id', $request->user()->id)->firstOrFail();

        $verification = $this->gatewayService->verifyPaystack($reference);
        if ($verification['ok']) {
            $this->markPaymentPaid($payment, $verification['gateway_reference'] ?? $reference, $verification['data'] ?? []);

            return redirect()->route('participant.payments.index')
                ->with('success', "Paystack payment confirmed! Receipt Ref: {$payment->reference}");
        }

        $payment->update(['status' => 'failed', 'notes' => $verification['message'] ?? 'Verification failed']);

        return redirect()->route('participant.payments.index')
            ->with('error', 'Paystack payment could not be verified: ' . ($verification['message'] ?? 'Unknown error'));
    }

    public function zainpayCallback(Request $request): RedirectResponse
    {
        $reference = (string) $request->query('reference', $request->query('txnRef', ''));
        $payment = Payment::where('reference', $reference)->where('user_id', $request->user()->id)->firstOrFail();

        $verification = $this->gatewayService->verifyZainpay($reference);
        if ($verification['ok']) {
            $this->markPaymentPaid($payment, $verification['gateway_reference'] ?? $reference, $verification['data'] ?? []);

            return redirect()->route('participant.payments.index')
                ->with('success', "ZainPay payment confirmed! Receipt Ref: {$payment->reference}");
        }

        $payment->update(['status' => 'failed', 'notes' => $verification['message'] ?? 'Verification failed']);

        return redirect()->route('participant.payments.index')
            ->with('error', 'ZainPay payment could not be verified: ' . ($verification['message'] ?? 'Unknown error'));
    }

    public function sandbox(Request $request, Payment $payment): View
    {
        if ($payment->user_id !== $request->user()->id) {
            abort(403);
        }

        return view('participant.payments.sandbox', compact('payment'));
    }

    public function sandboxComplete(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($request->input('action') === 'fail') {
            $payment->update(['status' => 'failed', 'notes' => 'Simulated test cancellation']);

            return redirect()->route('participant.payments.index')->with('error', 'Test payment was cancelled.');
        }

        $this->markPaymentPaid($payment, 'TEST-' . strtoupper(Str::random(8)), ['sandbox' => true]);

        return redirect()->route('participant.payments.index')
            ->with('success', "Test payment confirmed via {$payment->gatewayLabel()}! Receipt Ref: {$payment->reference}");
    }

    public function receipt(Request $request, Payment $payment): View
    {
        if ($payment->user_id !== $request->user()->id || $payment->status !== 'paid') {
            abort(403);
        }

        return view('participant.payments.receipt', [
            'payment' => $payment,
            'user' => $request->user(),
        ]);
    }

    private function markPaymentPaid(Payment $payment, string $gatewayRef, array $meta = []): void
    {
        if ($payment->status === 'paid') {
            return;
        }

        $payment->update([
            'status' => 'paid',
            'gateway_reference' => $gatewayRef,
            'metadata' => $meta,
            'paid_at' => now(),
        ]);

        ConferenceMailer::sendTemplate('payment_confirmation', $payment->user, [
            'name' => $payment->user->name,
            'reference' => $payment->reference,
            'amount' => $payment->formattedAmount(),
            'gateway' => $payment->gatewayLabel(),
            'paid_at' => $payment->paid_at->format('d M Y, h:i A'),
        ]);
    }
}
