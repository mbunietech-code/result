<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('examination_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('grading_scheme_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->decimal('total_marks', 8, 2)->default(0);
            $table->decimal('average', 6, 2)->default(0);
            $table->string('grade', 10)->nullable();
            $table->decimal('grade_points', 6, 2)->nullable();
            $table->unsignedInteger('position')->nullable();
            $table->unsignedInteger('position_out_of')->nullable();
            $table->boolean('passed')->nullable();
            $table->json('analysis')->nullable();
            $table->string('status', 20)->default('draft'); // draft|review|approved|published|archived
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['examination_id', 'student_id']);
            $table->index(['school_id', 'status']);
        });

        Schema::create('result_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('result_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('examination_subject_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->decimal('mark', 6, 2)->nullable();
            $table->string('grade', 10)->nullable();
            $table->decimal('grade_points', 6, 2)->nullable();
            $table->unsignedInteger('subject_position')->nullable();
            $table->string('remark', 100)->nullable();
            $table->timestamps();

            $table->unique(['result_id', 'examination_subject_id']);
        });

        Schema::create('result_change_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('result_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('result_item_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('reason');
            $table->timestamp('created_at')->nullable();

            $table->index('result_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('result_change_logs');
        Schema::dropIfExists('result_items');
        Schema::dropIfExists('results');
    }
};
