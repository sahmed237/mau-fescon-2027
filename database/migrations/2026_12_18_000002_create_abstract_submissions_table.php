<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abstract_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('reference_code')->unique();
            $table->string('title');
            $table->string('sub_theme');
            $table->text('co_authors')->nullable();
            $table->string('affiliation');
            $table->text('abstract_text');
            $table->string('keywords');
            $table->unsignedInteger('word_count')->default(0);
            $table->string('file_path')->nullable();
            $table->string('original_filename')->nullable();
            $table->string('status', 30)->default('pending'); // pending, approved, revision_requested, rejected
            $table->text('reviewer_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abstract_submissions');
    }
};
