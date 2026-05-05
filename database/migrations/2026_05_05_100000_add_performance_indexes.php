<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('exam_attempt', function (Blueprint $table) {
            $table->index(['exam_id', 'user_id', 'deleted_at'], 'ea_exam_user_deleted_idx');
        });
    }

    public function down(): void
    {
        Schema::table('exam_attempt', function (Blueprint $table) {
            $table->dropIndex('ea_exam_user_deleted_idx');
        });

        Schema::table('exams', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
    }
};
