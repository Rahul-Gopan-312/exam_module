<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('exam_questions')) {
            return;
        }

        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exam_id')->nullable()->index();
            $table->integer('exam_section_id')->nullable();
            $table->unsignedBigInteger('question_id')->nullable()->index();
            $table->integer('question_no')->nullable();
            $table->float('mark')->nullable();
            $table->float('negative_mark')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('exam_id')->references('id')->on('exams')->nullOnDelete();
            $table->foreign('question_id')->references('id')->on('question_bank')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_questions');
    }
};
