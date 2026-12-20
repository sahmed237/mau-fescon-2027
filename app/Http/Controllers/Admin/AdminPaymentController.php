<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\ConferenceMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['user', 'verifier'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }
        if ($request->filled('gateway')) {
            $query->where('gateway', $request->string('gateway'));
        }

        return view('admin.payments.index', [
            'payments' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->gateway !== 'bank_transfer') {
            return back()->with('error', 'Only offline bank transfer payments can be manually approved or rejected.');
        }

        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['action'] === 'approve') {
            $payment->update([
                'status' => 'paid',
                'paid_at' => now(),
                'verified_by' => $request->user()->id,
                'notes' => $validated['notes'] ?: 'Verified by administrator.',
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
                'status' => 'Approved by ' . $request->user()->name,
                'payments_url' => route('admin.payments.index'),
            ]);

            return back()->with('success', "Payment {$payment->reference} approved and receipt email sent.");
        }

        $payment->update([
            'status' => 'failed',
            'verified_by' => $request->user()->id,
            'notes' => $validated['notes'] ?: 'Rejected by administrator.',
        ]);

        return back()->with('status', "Payment {$payment->reference} marked as failed/rejected.");
    }

    public function downloadProof(Payment $payment): StreamedResponse
    {
        if (! $payment->proof_path || ! Storage::disk('public')->exists($payment->proof_path)) {
            abort(404, 'Proof of payment not found.');
        }

        return Storage::disk('public')->download($payment->proof_path);
    }
}
