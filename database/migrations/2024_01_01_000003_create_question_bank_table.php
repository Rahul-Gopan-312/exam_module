<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('question_bank')) {
            return;
        }

        Schema::create('question_bank', function (Blueprint $table) {
            $table->id();
            $table->integer('lesson_id')->nullable();
            $table->integer('subject_id')->nullable();
            $table->integer('course_id')->nullable();
            $table->string('lang_type', 25)->nullable();
            $table->text('title')->nullable();
            $table->text('title_ml')->nullable();
            $table->string('title_file', 200)->nullable();
            $table->integer('type')->nullable()->comment('1=MSQ, 2=MCQ, 3=NAT');
            $table->float('mark')->nullable();
            $table->float('negative_mark')->nullable();
            $table->integer('category_id')->nullable();
            $table->integer('performance_category_id')->nullable();
            $table->mediumText('hint')->nullable();
            $table->string('hint_file', 200)->nullable();
            $table->text('solution')->nullable();
            $table->text('solution_ml')->nullable();
            $table->string('solution_file', 200)->nullable();
            $table->tinyInteger('is_equation')->nullable();
            $table->tinyInteger('is_equation_solution')->nullable();
            $table->tinyInteger('number_of_options')->nullable();
            $table->json('options')->nullable();
            $table->json('options_ml')->nullable();
            $table->json('correct_answers')->nullable();
            $table->integer('order')->nullable();
            $table->tinyInteger('q_type')->nullable()->comment('1=text, 2=image');
            $table->double('range_from')->nullable();
            $table->double('range_to')->nullable();
            $table->integer('pdf_upload_id')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_bank');
    }
};
