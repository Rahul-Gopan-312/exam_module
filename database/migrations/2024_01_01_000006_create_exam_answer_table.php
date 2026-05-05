<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('exam_answer')) {
            return;
        }

        Schema::create('exam_answer', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('exam_id')->nullable()->index();
            $table->unsignedBigInteger('attempt_id')->nullable()->index();
            $table->unsignedBigInteger('question_id')->nullable()->index();
            $table->tinyInteger('answer_status')->nullable()->comment('1=correct, 2=incorrect, 3=skip');
            $table->json('answer_correct')->nullable();
            $table->json('answer_submitted')->nullable();
            $table->integer('marked_for_review')->default(0);
            $table->time('time_taken')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('exam_id')->references('id')->on('exams')->nullOnDelete();
            $table->foreign('attempt_id')->references('id')->on('exam_attempt')->nullOnDelete();
            $table->foreign('question_id')->references('id')->on('question_bank')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_answer');
    }
};
