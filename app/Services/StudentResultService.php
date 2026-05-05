<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentResultService
{
    public function getResult(Exam $exam, int $attemptId, int $perPage = 10): array
    {
        $attempt = ExamAttempt::with('user')
            ->where('exam_id', $exam->id)
            ->where('id', $attemptId)
            ->whereNull('deleted_at')
            ->first();

        if (! $attempt) {
            throw new ModelNotFoundException('Attempt not found for this exam.');
        }

        $answers = $attempt->answers()
            ->with('questionBank')
            ->paginate($perPage);

        return compact('attempt', 'answers');
    }
}
