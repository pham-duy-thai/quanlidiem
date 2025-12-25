<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('score_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('score_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('old_midterm_score', 5, 2)->nullable();
            $table->decimal('old_final_score', 5, 2)->nullable();
            $table->decimal('old_average_score', 5, 2)->nullable();
            $table->string('old_grade', 10)->nullable();
            $table->decimal('new_midterm_score', 5, 2)->nullable();
            $table->decimal('new_final_score', 5, 2)->nullable();
            $table->decimal('new_average_score', 5, 2)->nullable();
            $table->string('new_grade', 10)->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('score_histories');
    }
};
