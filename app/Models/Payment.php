<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'user_id',
        'abstract_submission_id',
        'reference',
        'gateway',
        'gateway_reference',
        'category',
        'currency',
        'amount',
        'status',
        'proof_path',
        'notes',
        'metadata',
        'paid_at',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'metadata' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function abstractSubmission(): BelongsTo
    {
        return $this->belongsTo(AbstractSubmission::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function formattedAmount(): string
    {
        $symbol = $this->currency === 'USD' ? 'US$' : '₦';

        return $symbol . number_format((float) $this->amount, 2);
    }

    public function gatewayLabel(): string
    {
        return match ($this->gateway) {
            'paystack' => 'Paystack',
            'zainpay' => 'ZainPay',
            'bank_transfer' => 'Bank Transfer',
            default => ucfirst($this->gateway),
        };
    }
}
