<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('exam_attempt')) {
            return;
        }

        Schema::create('exam_attempt', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('exam_id')->nullable()->index();
            $table->integer('attempt_count')->nullable();
            $table->integer('question_no')->nullable();
            $table->json('question_id')->nullable();
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
            $table->time('time_taken')->nullable();
            $table->double('correct')->nullable();
            $table->double('incorrect')->nullable();
            $table->double('skip')->nullable();
            $table->double('score')->nullable();
            $table->enum('exam_status', ['active', 'paused', 'submitted'])->default('active');
            $table->tinyInteger('submit_status')->nullable()->comment('0=incomplete, 1=completed, 2=paused');
            $table->integer('is_retake')->default(0)->comment('1=retake attempt');
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('exam_id')->references('id')->on('exams')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_attempt');
    }
};
