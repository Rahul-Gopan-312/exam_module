<?php

use App\Models\ExamAttempt;

if (! function_exists('exam_participants_count')) {
    function exam_participants_count(int $examId): int
    {
        return ExamAttempt::where('exam_id', $examId)
            ->distinct('user_id')
            ->count('user_id');
    }
}
