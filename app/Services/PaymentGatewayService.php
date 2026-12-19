<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentGatewayService
{
    public function initializePaystack(Payment $payment, User $user, string $callbackUrl): array
    {
        $secretKey = Setting::getValue('paystack_secret_key', '');

        if (empty($secretKey)) {
            return [
                'ok' => false,
                'demo_available' => true,
                'message' => 'Paystack secret key is not configured yet in Admin Settings.',
            ];
        }

        $amountInSubunit = (int) round((float) $payment->amount * 100);

        try {
            $response = Http::withToken($secretKey)
                ->acceptJson()
                ->timeout(20)
                ->post('https://api.paystack.co/transaction/initialize', [
                    'email' => $user->email,
                    'amount' => $amountInSubunit,
                    'currency' => $payment->currency,
                    'reference' => $payment->reference,
                    'callback_url' => $callbackUrl,
                    'metadata' => [
                        'payment_id' => $payment->id,
                        'user_id' => $user->id,
                        'category' => $payment->category,
                    ],
                ]);

            if ($response->successful() && ($response->json('status') === true)) {
                return [
                    'ok' => true,
                    'authorization_url' => $response->json('data.authorization_url'),
                    'access_code' => $response->json('data.access_code'),
                    'reference' => $response->json('data.reference'),
                ];
            }

            Log::warning('Paystack initialize failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'ok' => false,
                'message' => $response->json('message') ?? 'Unable to initialize Paystack transaction.',
            ];
        } catch (\Throwable $e) {
            Log::error('Paystack initialize exception: ' . $e->getMessage());

            return [
                'ok' => false,
                'message' => 'Could not connect to Paystack right now: ' . $e->getMessage(),
            ];
        }
    }

    public function verifyPaystack(string $reference): array
    {
        $secretKey = Setting::getValue('paystack_secret_key', '');
        if (empty($secretKey)) {
            return ['ok' => false, 'message' => 'Paystack secret key is not configured.'];
        }

        $response = Http::withToken($secretKey)
            ->acceptJson()
            ->timeout(20)
            ->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($response->successful() && $response->json('status') === true && $response->json('data.status') === 'success') {
            return [
                'ok' => true,
                'gateway_reference' => (string) $response->json('data.id'),
                'data' => $response->json('data'),
            ];
        }

        return [
            'ok' => false,
            'message' => $response->json('message') ?? 'Paystack verification failed.',
        ];
    }

    public function initializeZainpay(Payment $payment, User $user, string $callbackUrl): array
    {
        $privateKey = Setting::getValue('zainpay_private_key', '') ?: Setting::getValue('zainpay_public_key', '');
        $zainboxCode = Setting::getValue('zainpay_zainbox_code', '');
        $mode = Setting::getValue('zainpay_mode', 'sandbox');

        if (empty($privateKey) || empty($zainboxCode)) {
            return [
                'ok' => false,
                'demo_available' => true,
                'message' => 'ZainPay Private Key (Bearer Token) or Zainbox Code is not configured yet in Admin Settings.',
            ];
        }

        $baseUrl = $mode === 'live' ? 'https://api.zainpay.ng' : 'https://sandbox.zainpay.ng';

        try {
            $response = Http::withToken($privateKey)
                ->acceptJson()
                ->timeout(20)
                ->post("{$baseUrl}/zainbox/card/initialize/payment", [
                    'amount' => (string) (int) round((float) $payment->amount),
                    'txnRef' => $payment->reference,
                    'mobileNumber' => preg_replace('/\D+/', '', (string) ($user->phone ?: '08000000000')),
                    'zainboxCode' => $zainboxCode,
                    'emailAddress' => $user->email,
                    'callBackUrl' => $callbackUrl,
                    'currencyCode' => $payment->currency ?: 'NGN',
                    'paymentChannels' => ['card', 'bank_transfer'],
                    'logoUrl' => asset('assets/conference-flier.jpg'),
                ]);

            $paymentUrl = $response->json('data');
            if ($response->successful() && is_string($paymentUrl) && str_starts_with($paymentUrl, 'http')) {
                return [
                    'ok' => true,
                    'authorization_url' => $paymentUrl,
                    'reference' => $payment->reference,
                ];
            }

            Log::warning('ZainPay initialize failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            $errorDetail = $response->json('description')
                ?? $response->json('message')
                ?? ('ZainPay error (HTTP ' . $response->status() . '): ' . $response->body());

            return [
                'ok' => false,
                'message' => $errorDetail,
            ];
        } catch (\Throwable $e) {
            Log::error('ZainPay initialize exception: ' . $e->getMessage());

            return [
                'ok' => false,
                'message' => 'Could not connect to ZainPay right now: ' . $e->getMessage(),
            ];
        }
    }

    public function verifyZainpay(string $txnRef): array
    {
        $privateKey = Setting::getValue('zainpay_private_key', '') ?: Setting::getValue('zainpay_public_key', '');
        $mode = Setting::getValue('zainpay_mode', 'sandbox');

        if (empty($privateKey)) {
            return ['ok' => false, 'message' => 'ZainPay Private Key (Bearer Token) is not configured.'];
        }

        $baseUrl = $mode === 'live' ? 'https://api.zainpay.ng' : 'https://sandbox.zainpay.ng';

        $response = Http::withToken($privateKey)
            ->acceptJson()
            ->timeout(20)
            ->get("{$baseUrl}/virtual-account/wallet/transaction/verify/{$txnRef}");

        if ($response->successful() && in_array(strtolower((string) $response->json('data.paymentStatus')), ['success', 'successful', 'paid'], true)) {
            return [
                'ok' => true,
                'gateway_reference' => (string) ($response->json('data.txnRef') ?? $txnRef),
                'data' => $response->json('data'),
            ];
        }

        return [
            'ok' => false,
            'message' => $response->json('description') ?? 'ZainPay verification failed.',
        ];
    }
}
