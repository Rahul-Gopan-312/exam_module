<?php

use App\Http\Controllers\Api\ExamReportController;
use App\Http\Controllers\Api\StudentResultController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('exams', [ExamReportController::class, 'index']);
    Route::get('exams/{exam}/report', [ExamReportController::class, 'report']);
    Route::get('exams/{exam}/leaderboard', [ExamReportController::class, 'leaderboard']);
    Route::get('exams/{exam}/attempts/{attempt}/result', [StudentResultController::class, 'show']);
});
