<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Database\Eloquent\Collection;

class LeaderboardService
{
    public function getTopTen(Exam $exam): Collection
    {
        return ExamAttempt::with('user')
            ->where('exam_id', $exam->id)
            ->where('submit_status', 1)
            ->whereNull('deleted_at')
            ->orderByDesc('score')
            ->limit(10)
            ->get();
    }
}
