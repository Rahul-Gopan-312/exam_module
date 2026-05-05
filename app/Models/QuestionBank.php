<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionBank extends Model
{
    use SoftDeletes;

    protected $table = 'question_bank';

    protected $fillable = [
        'lesson_id', 'subject_id', 'course_id', 'lang_type', 'title', 'title_ml',
        'title_file', 'type', 'mark', 'negative_mark', 'options', 'options_ml',
        'correct_answers', 'number_of_options', 'solution', 'solution_ml',
        'hint', 'q_type', 'range_from', 'range_to', 'order',
    ];

    protected $casts = [
        'options'          => 'array',
        'options_ml'       => 'array',
        'correct_answers'  => 'array',
    ];

    public function examQuestions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class, 'question_id');
    }

    public function examAnswers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class, 'question_id');
    }
}
