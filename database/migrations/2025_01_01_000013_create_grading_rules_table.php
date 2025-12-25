<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grading_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('midterm_weight', 4, 2)->default(0.4);
            $table->decimal('final_weight', 4, 2)->default(0.6);
            $table->decimal('grade_a_min', 4, 2)->default(8.5);
            $table->decimal('grade_b_min', 4, 2)->default(7.0);
            $table->decimal('grade_c_min', 4, 2)->default(5.5);
            $table->decimal('grade_d_min', 4, 2)->default(4.0);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grading_rules');
    }
};
