<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->timestamp('entry_open_at')->nullable()->after('exam_date');
            $table->timestamp('entry_close_at')->nullable()->after('entry_open_at');
        });
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['entry_open_at', 'entry_close_at']);
        });
    }
};
