<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamAttempt extends Model
{
    use SoftDeletes;

    protected $table = 'exam_attempt';

    protected $fillable = [
        'user_id', 'exam_id', 'attempt_count', 'question_no', 'question_id',
        'start_time', 'end_time', 'time_taken', 'correct', 'incorrect', 'skip',
        'score', 'exam_status', 'submit_status', 'is_retake',
    ];

    protected $casts = ['question_id' => 'array'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class, 'attempt_id');
    }
}
