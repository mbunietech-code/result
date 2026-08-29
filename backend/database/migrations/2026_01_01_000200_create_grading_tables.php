<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grading_schemes', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->string('status', 20)->default('active'); // active|frozen|archived
            $table->timestamps();

            $table->index(['school_id', 'status']);
        });

        Schema::create('grading_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grading_scheme_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('grade', 10);
            $table->decimal('min_mark', 5, 2);
            $table->decimal('max_mark', 5, 2);
            $table->decimal('points', 5, 2)->default(0);
            $table->string('remark', 100)->nullable();
            $table->timestamps();

            $table->unique(['grading_scheme_id', 'grade']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_rules');
        Schema::dropIfExists('grading_schemes');
    }
};
