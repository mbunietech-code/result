<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('student_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('examination_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('payment_service_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('internal_reference', 100)->unique();
            $table->string('provider', 50)->default('clickpesa');
            $table->string('provider_reference', 255)->nullable();
            $table->decimal('amount', 15, 2);
            $table->char('currency', 3)->default('TZS');
            $table->string('payment_method', 50)->nullable();
            // pending|processing|paid|failed|cancelled|expired|refunded
            $table->string('status', 20)->default('pending');
            $table->string('idempotency_key', 64)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index('provider_reference');
            $table->index(['school_id', 'status']);
            $table->index(['user_id', 'created_at']);
            $table->unique(['user_id', 'idempotency_key']);
        });

        Schema::create('service_access', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('examination_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('payment_transaction_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->string('service_code', 50);
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('status', 20)->default('active'); // active|revoked|expired
            $table->timestamps();

            $table->index(['user_id', 'service_code']);
            $table->index(['student_id', 'examination_id', 'service_code'], 'idx_service_access_scope');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_access');
        Schema::dropIfExists('payment_transactions');
    }
};
