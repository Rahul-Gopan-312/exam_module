<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->unsignedInteger('participants_count')->default(0)->after('pass_marks');
        });

        // Backfill existing counts
        DB::statement('
            UPDATE exams
            SET participants_count = (
                SELECT COUNT(*) FROM exam_attempt
                WHERE exam_attempt.exam_id = exams.id
                AND exam_attempt.deleted_at IS NULL
            )
        ');
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn('participants_count');
        });
    }
};
