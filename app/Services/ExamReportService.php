<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ExamReportService
{
    public function getAttemptsByExam(Exam $exam, int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return ExamAttempt::with('user')
            ->where('exam_id', $exam->id)
            ->where('submit_status', 1)
            ->whereNull('deleted_at')
            ->paginate($perPage);
    }
}
