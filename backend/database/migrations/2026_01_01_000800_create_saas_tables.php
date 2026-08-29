<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->char('currency', 3)->default('TZS');
            $table->string('billing_cycle', 20)->default('monthly'); // monthly|quarterly|annual
            $table->unsignedInteger('max_students')->nullable();
            $table->unsignedInteger('max_teachers')->nullable();
            $table->json('features')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamps();
        });

        Schema::create('school_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('subscription_plan_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status', 20)->default('trial'); // trial|active|suspended|expired|cancelled
            $table->boolean('auto_renew')->default(false);
            $table->timestamps();

            $table->index(['school_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_subscriptions');
        Schema::dropIfExists('subscription_plans');
    }
};
