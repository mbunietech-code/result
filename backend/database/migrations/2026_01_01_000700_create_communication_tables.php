<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_templates', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('code', 50);
            $table->string('name', 150);
            $table->text('content');
            $table->string('status', 20)->default('active');
            $table->timestamps();

            $table->unique(['school_id', 'code']);
        });

        Schema::create('sms_messages', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('parents')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('student_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('sms_templates')->cascadeOnUpdate()->nullOnDelete();
            $table->string('type', 50)->nullable(); // result|payment|announcement|otp
            $table->string('phone', 30);
            $table->text('message');
            $table->string('provider', 50)->default('beem');
            $table->string('provider_message_id', 191)->nullable();
            // queued|processing|sent|delivered|failed|cancelled
            $table->string('status', 20)->default('queued');
            $table->decimal('cost', 12, 4)->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'status']);
            $table->index('parent_id');
            $table->index('student_id');
            $table->index('provider_message_id');
            $table->index('created_at');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->nullable()->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('type', 80);
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('sms_messages');
        Schema::dropIfExists('sms_templates');
    }
};
