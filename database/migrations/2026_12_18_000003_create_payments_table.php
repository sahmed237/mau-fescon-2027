<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('abstract_submission_id')->nullable()->constrained('abstract_submissions')->nullOnDelete();
            $table->string('reference')->unique();
            $table->string('gateway', 30); // paystack, zainpay, bank_transfer
            $table->string('gateway_reference')->nullable();
            $table->string('category', 30)->default('local');
            $table->string('currency', 10)->default('NGN');
            $table->decimal('amount', 12, 2);
            $table->string('status', 30)->default('pending'); // pending, awaiting_verification, paid, failed
            $table->string('proof_path')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
