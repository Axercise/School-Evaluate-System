<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_term_id')->constrained('academic_terms')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(
                ['academic_term_id', 'student_id', 'teacher_id', 'subject_id'],
                'uq_eval_term_student_teacher_subject'
            );
            $table->index(['academic_term_id', 'teacher_id', 'subject_id'], 'idx_eval_term_teacher_subject');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
