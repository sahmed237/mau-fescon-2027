<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('participant_categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('label', 120);
            $table->string('badge', 40)->nullable();
            $table->string('currency', 10)->default('NGN');
            $table->string('symbol', 10)->default('₦');
            $table->decimal('amount', 12, 2);
            $table->string('description', 500)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        $now = now();
        DB::table('participant_categories')->insert([
            [
                'slug' => 'local',
                'label' => 'Local Participant',
                'badge' => 'Standard',
                'currency' => 'NGN',
                'symbol' => '₦',
                'amount' => 30000.00,
                'description' => 'Academics, researchers, professionals, policymakers, and practitioners within Nigeria.',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'student',
                'label' => 'Student (Local)',
                'badge' => 'Academic',
                'currency' => 'NGN',
                'symbol' => '₦',
                'amount' => 15000.00,
                'description' => 'Undergraduate and postgraduate students with valid student ID.',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'international',
                'label' => 'International Participant',
                'badge' => 'Global',
                'currency' => 'USD',
                'symbol' => 'US$',
                'amount' => 100.00,
                'description' => 'International scholars and development partners attending from outside Nigeria.',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'slug' => 'accompanying',
                'label' => 'Accompanying Person',
                'badge' => 'Guest',
                'currency' => 'NGN',
                'symbol' => '₦',
                'amount' => 20000.00,
                'description' => 'Guests accompanying registered conference participants.',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('participant_categories');
    }
};
