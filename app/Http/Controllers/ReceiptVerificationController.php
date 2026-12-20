<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\View\View;

class ReceiptVerificationController extends Controller
{
    public function show(string $reference): View
    {
        $payment = Payment::with(['user', 'abstractSubmission'])
            ->where('reference', $reference)
            ->first();

        return view('receipt-verify', [
            'reference' => $reference,
            'payment' => $payment,
            'isValid' => $payment !== null && $payment->status === 'paid',
        ]);
    }
}
