<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamAnswer extends Model
{
    use SoftDeletes;

    protected $table = 'exam_answer';

    protected $fillable = [
        'user_id', 'exam_id', 'attempt_id', 'question_id',
        'answer_status', 'answer_correct', 'answer_submitted',
        'marked_for_review', 'time_taken',
    ];

    protected $casts = [
        'answer_correct'   => 'array',
        'answer_submitted' => 'array',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'attempt_id');
    }

    public function questionBank(): BelongsTo
    {
        return $this->belongsTo(QuestionBank::class, 'question_id');
    }
}
