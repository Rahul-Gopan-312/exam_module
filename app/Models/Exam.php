<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use SoftDeletes;

    protected $table = 'exams';

    protected $fillable = ['title', 'description', 'duration_minutes', 'total_marks', 'pass_marks'];

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function examQuestions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class);
    }

    public function uniqueParticipantsCount(): int
    {
        return exam_participants_count($this->id);
    }

    public function scopeWithParticipantsCount($query): void
    {
        $query->addSelect([
            'participants_count' => ExamAttempt::selectRaw('COUNT(DISTINCT user_id)')
                ->whereColumn('exam_id', 'exams.id')
                ->where('exam_attempt.submit_status', '1')
                ->whereNull('deleted_at'),
        ]);
    }
}
