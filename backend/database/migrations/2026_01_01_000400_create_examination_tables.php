<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examinations', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('grading_scheme_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->string('name', 150);
            $table->string('type', 50)->nullable(); // monthly|midterm|terminal|annual|mock|national|custom
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('pass_average', 5, 2)->nullable();
            $table->boolean('ranking_enabled')->nullable(); // null => inherit school setting
            // draft|open|closed|submitted|review|approved|published|archived
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['school_id', 'academic_year_id']);
            $table->index(['school_id', 'term_id']);
            $table->index(['school_id', 'status']);
        });

        Schema::create('examination_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['examination_id', 'class_id']);
        });

        Schema::create('examination_subjects', function (Blueprint $table) {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('examination_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->decimal('maximum_mark', 6, 2)->default(100);
            $table->decimal('pass_mark', 6, 2)->default(0);
            $table->timestamps();

            $table->unique(['examination_id', 'subject_id']);
        });

        Schema::create('teacher_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('term_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['teacher_id', 'class_id', 'subject_id', 'academic_year_id', 'term_id'], 'uq_teacher_assignment');
            $table->index(['school_id', 'class_id', 'subject_id']);
        });

        Schema::create('marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('examination_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('examination_subject_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->decimal('mark', 6, 2);
            $table->string('status', 20)->default('draft'); // draft|submitted|approved|locked
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->unique(['examination_id', 'examination_subject_id', 'student_id'], 'uq_mark_student_subject');
            $table->index(['school_id', 'examination_id']);
            $table->index(['examination_subject_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marks');
        Schema::dropIfExists('teacher_assignments');
        Schema::dropIfExists('examination_subjects');
        Schema::dropIfExists('examination_classes');
        Schema::dropIfExists('examinations');
    }
};
