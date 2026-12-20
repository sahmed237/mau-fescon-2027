<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Setting;
use App\Services\ConferenceMailer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function zainpay(Request $request): JsonResponse
    {
        $rawBody = $request->getContent();
        $signature = $request->header('Zainpay-Signature') ?? $request->header('x-zainpay-signature');

        Log::info('ZainPay webhook received', [
            'has_signature' => ! empty($signature),
            'payload' => $request->all(),
        ]);

        $signingKeys = array_values(array_filter([
            Setting::getValue('zainpay_secret_key', ''),
            Setting::getValue('zainpay_private_key', ''),
        ]));

        if (! empty($signingKeys)) {
            $valid = false;
            if (! empty($signature)) {
                $sigLower = strtolower(trim($signature));
                foreach ($signingKeys as $key) {
                    if (hash_equals(strtolower(hash_hmac('sha256', $rawBody, $key)), $sigLower)) {
                        $valid = true;
                        break;
                    }
                }
            }

            if (! $valid) {
                Log::warning('ZainPay webhook rejected: invalid or missing Zainpay-Signature.');

                return response()->json(['status' => 'invalid signature'], 401);
            }
        }

        $payload = $request->all();
        $event = strtolower((string) ($payload['event'] ?? ''));
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : $payload;

        $reference = (string) ($data['txnRef'] ?? $data['paymentRef'] ?? $data['reference'] ?? '');
        $status = strtolower((string) ($data['paymentStatus'] ?? $data['status'] ?? $data['txnStatus'] ?? ''));

        if ($reference === '') {
            return response()->json(['status' => 'ignored', 'reason' => 'missing reference'], 200);
        }

        $payment = Payment::where('reference', $reference)->first();
        if (! $payment) {
            return response()->json(['status' => 'ignored', 'reason' => 'payment not found'], 200);
        }

        $isSuccess = str_contains($event, 'success')
            || in_array($status, ['success', 'successful', 'paid', 'completed'], true);

        if ($isSuccess && $payment->status !== 'paid') {
            $payment->update([
                'status' => 'paid',
                'gateway_reference' => (string) ($data['txnRef'] ?? $data['id'] ?? $reference),
                'metadata' => $payload,
                'paid_at' => now(),
                'notes' => 'Confirmed via ZainPay webhook.',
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
                'status' => 'Confirmed (Webhook)',
                'payments_url' => route('admin.payments.index'),
            ]);
        }

        return response()->json(['status' => 'ok'], 200);
    }

    public function paystack(Request $request): JsonResponse
    {
        $rawBody = $request->getContent();
        $secretKey = Setting::getValue('paystack_secret_key', '');
        $signature = $request->header('x-paystack-signature');

        if (! empty($secretKey)) {
            $computed = hash_hmac('sha512', $rawBody, $secretKey);
            if (! $signature || ! hash_equals($computed, $signature)) {
                Log::warning('Paystack webhook rejected: invalid signature.');

                return response()->json(['status' => 'invalid signature'], 401);
            }
        }

        $payload = $request->all();
        $event = strtolower((string) ($payload['event'] ?? ''));
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : [];
        $reference = (string) ($data['reference'] ?? '');

        if ($event === 'charge.success' && $reference !== '') {
            $payment = Payment::where('reference', $reference)->first();
            if ($payment && $payment->status !== 'paid') {
                $payment->update([
                    'status' => 'paid',
                    'gateway_reference' => (string) ($data['id'] ?? $reference),
                    'metadata' => $payload,
                    'paid_at' => now(),
                    'notes' => 'Confirmed via Paystack webhook.',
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
                    'status' => 'Confirmed (Paystack Webhook)',
                    'payments_url' => route('admin.payments.index'),
                ]);
            }
        }

        return response()->json(['status' => 'ok'], 200);
    }
}
