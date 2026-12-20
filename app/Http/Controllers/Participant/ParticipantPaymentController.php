<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\AbstractSubmission;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\ConferenceMailer;
use App\Services\PaymentGatewayService;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ParticipantPaymentController extends Controller
{
    public function __construct(private PaymentGatewayService $gatewayService) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('participant.payments.index', [
            'user' => $user,
            'categoryInfo' => $user->categoryInfo(),
            'payments' => $user->payments()->with('abstractSubmission')->latest()->get(),
        ]);
    }

    public function payForAbstract(Request $request, AbstractSubmission $abstract): View|RedirectResponse
    {
        $user = $request->user();
        if ($abstract->user_id !== $user->id) {
            abort(403);
        }

        $requireApproval = Setting::getValue('require_approval_for_payment', '0') === '1';
        if ($requireApproval && $abstract->status !== 'approved') {
            return redirect()->route('participant.abstracts.index')
                ->with('warning', "Abstract {$abstract->reference_code} must be approved before payment.");
        }

        $abstract->load('payments');
        if ($abstract->isPaid()) {
            return redirect()->route('participant.payments.receipt', $abstract->paidPayment())
                ->with('success', "Abstract {$abstract->reference_code} is already paid.");
        }

        return view('participant.payments.pay', [
            'user' => $user,
            'abstract' => $abstract,
            'categoryInfo' => $user->categoryInfo(),
            'attempts' => $abstract->payments()->latest()->get(),
            'paystackEnabled' => Setting::getValue('paystack_enabled', '1') === '1',
            'zainpayEnabled' => Setting::getValue('zainpay_enabled', '1') === '1',
            'bankEnabled' => Setting::getValue('bank_transfer_enabled', '1') === '1',
        ]);
    }

    public function initiate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'abstract_submission_id' => ['required', 'integer', 'exists:abstract_submissions,id'],
            'gateway' => ['required', 'in:paystack,zainpay,bank_transfer'],
            'bank_reference' => ['nullable', 'string', 'max:120'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $user = $request->user();
        $abstract = AbstractSubmission::where('id', $validated['abstract_submission_id'])
            ->where('user_id', $user->id)
            ->firstOrFail();

        $requireApproval = Setting::getValue('require_approval_for_payment', '0') === '1';
        if ($requireApproval && $abstract->status !== 'approved') {
            return redirect()->route('participant.abstracts.index')
                ->with('error', 'Your abstract must be approved before making payment.');
        }

        // 1. Prevent duplicate payment if already paid or awaiting manual verification
        if ($abstract->payments()->where('status', 'paid')->exists()) {
            return redirect()->route('participant.abstracts.index')
                ->with('success', "Abstract {$abstract->reference_code} has already been paid for.");
        }

        if ($abstract->payments()->where('status', 'awaiting_verification')->exists()) {
            return redirect()->route('participant.abstracts.pay', $abstract)
                ->with('warning', "A bank transfer for {$abstract->reference_code} is already awaiting admin verification.");
        }

        // 2. Re-query any previous online attempts for this abstract before creating a new payment
        $previousOnlineAttempts = $abstract->payments()
            ->whereIn('gateway', ['zainpay', 'paystack'])
            ->where('status', '!=', 'paid')
            ->latest()
            ->get();

        foreach ($previousOnlineAttempts as $prev) {
            $check = $prev->gateway === 'zainpay'
                ? $this->gatewayService->verifyZainpay($prev->reference)
                : $this->gatewayService->verifyPaystack($prev->reference);

            if ($check['ok']) {
                $this->markPaymentPaid($prev, $check['gateway_reference'] ?? $prev->reference, $check['data'] ?? []);

                return redirect()->route('participant.abstracts.index')
                    ->with('success', "Previous payment ({$prev->reference}) for {$abstract->reference_code} was already successful and has now been confirmed. No new payment was initiated.");
            }
        }

        $cat = $user->categoryInfo();
        $reference = 'FES-PAY-' . strtoupper(Str::random(8));

        if ($validated['gateway'] === 'bank_transfer') {
            $proofPath = $request->hasFile('proof')
                ? $request->file('proof')->store('payment-proofs', 'public')
                : null;

            $bankPayment = $user->payments()->create([
                'abstract_submission_id' => $abstract->id,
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

            ConferenceMailer::notifyAdmins('notify_on_payment_received', 'admin_payment_notification', [
                'participant_name' => $user->name,
                'participant_email' => $user->email,
                'reference' => $bankPayment->reference,
                'amount' => $bankPayment->formattedAmount(),
                'gateway' => $bankPayment->gatewayLabel(),
                'status' => 'Awaiting Verification',
                'payments_url' => route('admin.payments.index'),
            ]);

            return redirect()->route('participant.payments.index')
                ->with('success', "Bank transfer submission received (Ref: {$reference}) for {$abstract->reference_code}. An administrator will verify your payment shortly.");
        }

        $payment = $user->payments()->create([
            'abstract_submission_id' => $abstract->id,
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

            $payment->update([
                'status' => 'failed',
                'notes' => $result['message'] ?? 'Paystack initialization failed.',
            ]);

            return redirect()->route('participant.abstracts.pay', $abstract)
                ->with('error', $result['message'] ?? 'Unable to start Paystack payment.');
        }

        $result = $this->gatewayService->initializeZainpay($payment, $user, route('participant.payments.callback.zainpay'));
        if ($result['ok']) {
            return redirect()->away($result['authorization_url']);
        }

        $payment->update([
            'status' => 'failed',
            'notes' => $result['message'] ?? 'ZainPay initialization failed.',
        ]);

        return redirect()->route('participant.abstracts.pay', $abstract)
            ->with('error', $result['message'] ?? 'Unable to start ZainPay payment.');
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

        $payment->update(['notes' => $verification['message'] ?? 'Awaiting confirmation']);

        return redirect()->route('participant.payments.index')
            ->with('warning', 'Paystack payment is not confirmed yet (' . ($verification['message'] ?? 'Pending') . '). If you completed the payment, click "I Have Made Payment" below to re-verify.');
    }

    public function zainpayCallback(Request $request): RedirectResponse
    {
        Log::info('ZainPay callback hit', ['query' => $request->query()]);

        $rawRef = (string) ($request->query('txnRef')
            ?? $request->query('reference')
            ?? $request->query('trxref')
            ?? $request->query('paymentRef')
            ?? '');

        // Guard against gateways appending a second '?' to callback URLs
        $reference = $rawRef !== '' ? strtok($rawRef, '?') : '';

        $payment = $reference !== ''
            ? Payment::where('reference', $reference)->where('user_id', $request->user()->id)->first()
            : $request->user()->payments()->where('gateway', 'zainpay')->where('status', '!=', 'paid')->latest()->first();

        if (! $payment) {
            return redirect()->route('participant.payments.index')
                ->with('warning', 'Returned from ZainPay, but transaction reference was missing. Use "I Have Made Payment" on your transaction below to verify.');
        }

        if ($payment->status === 'paid') {
            return redirect()->route('participant.payments.index')
                ->with('success', "ZainPay payment confirmed! Receipt Ref: {$payment->reference}");
        }

        $verification = $this->gatewayService->verifyZainpay($payment->reference);
        if ($verification['ok']) {
            $this->markPaymentPaid($payment, $verification['gateway_reference'] ?? $payment->reference, $verification['data'] ?? []);

            return redirect()->route('participant.payments.index')
                ->with('success', "ZainPay payment confirmed! Receipt Ref: {$payment->reference}");
        }

        $payment->update(['notes' => $verification['message'] ?? 'Awaiting confirmation']);

        return redirect()->route('participant.payments.index')
            ->with('warning', 'Your payment has not been confirmed by ZainPay yet (' . ($verification['message'] ?? 'Pending') . '). If you have already been debited, click "I Have Made Payment" below to re-query.');
    }

    public function requery(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($payment->status === 'paid') {
            return redirect()->route('participant.payments.index')
                ->with('success', "Payment {$payment->reference} is already confirmed!");
        }

        if (! in_array($payment->gateway, ['zainpay', 'paystack'], true)) {
            return redirect()->route('participant.payments.index')
                ->with('info', 'Bank transfers are verified manually by the conference administrator.');
        }

        $verification = $payment->gateway === 'zainpay'
            ? $this->gatewayService->verifyZainpay($payment->reference)
            : $this->gatewayService->verifyPaystack($payment->reference);

        if ($verification['ok']) {
            $this->markPaymentPaid($payment, $verification['gateway_reference'] ?? $payment->reference, $verification['data'] ?? []);

            return redirect()->route('participant.payments.index')
                ->with('success', "{$payment->gatewayLabel()} payment verified and confirmed! Receipt Ref: {$payment->reference}");
        }

        $payment->update([
            'notes' => 'Re-query: ' . ($verification['message'] ?? 'Not confirmed yet'),
        ]);

        return redirect()->route('participant.payments.index')
            ->with('warning', "Status for {$payment->reference}: " . ($verification['message'] ?? 'Payment not confirmed yet by gateway. Please try again in a few moments.'));
    }

    public function receipt(Request $request, Payment $payment): View
    {
        if ($payment->user_id !== $request->user()->id || $payment->status !== 'paid') {
            abort(403);
        }

        $payment->load(['abstractSubmission', 'verifier']);
        $verifyUrl = route('receipt.verify', $payment->reference);

        $renderer = new ImageRenderer(
            new RendererStyle(140, 1),
            new SvgImageBackEnd()
        );
        $qrSvg = (new Writer($renderer))->writeString($verifyUrl);

        return view('participant.payments.receipt', [
            'payment' => $payment,
            'user' => $request->user(),
            'verifyUrl' => $verifyUrl,
            'qrSvg' => $qrSvg,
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

        ConferenceMailer::notifyAdmins('notify_on_payment_received', 'admin_payment_notification', [
            'participant_name' => $payment->user->name,
            'participant_email' => $payment->user->email,
            'reference' => $payment->reference,
            'amount' => $payment->formattedAmount(),
            'gateway' => $payment->gatewayLabel(),
            'status' => 'Confirmed (Paid)',
            'payments_url' => route('admin.payments.index'),
        ]);
    }
}
