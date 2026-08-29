<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('name');
            $table->string('code', 50)->unique();
            $table->string('registration_number', 100)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->string('region', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('logo_path', 500)->nullable();
            $table->string('timezone', 64)->default('Africa/Dar_es_Salaam');
            $table->string('status', 20)->default('active'); // active|suspended|inactive|trial
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });

        Schema::create('school_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('key');
            $table->json('value')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'key']);
        });

        Schema::create('payment_services', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('code', 50);   // RESULT_VIEW|RESULT_DETAILED|SMS_RESULT|RESULT_PDF|CERTIFICATE
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 15, 2)->default(0);
            $table->char('currency', 3)->default('TZS');
            $table->boolean('payment_required')->default(false);
            $table->string('status', 20)->default('enabled'); // enabled|disabled
            $table->timestamps();

            $table->unique(['school_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_services');
        Schema::dropIfExists('school_settings');
        Schema::dropIfExists('schools');
    }
};
