<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $table->string('semester', 20);
            $table->string('academic_year', 20);
            $table->date('exam_date')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->timestamps();

            $table->unique(['subject_id', 'class_id', 'semester', 'academic_year'], 'exam_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
