<?php

use App\Http\Controllers\Web\ExamReportController;
use App\Http\Controllers\Web\StudentResultController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ExamReportController::class, 'index'])->name('exams.index');
Route::get('/questions', [\App\Http\Controllers\Web\QuestionController::class, 'index'])->name('questions.index');
Route::get('/exams/{exam}/questions', [ExamReportController::class, 'questions'])->name('exams.questions');
Route::get('/exams/{exam}/report', [ExamReportController::class, 'report'])->name('exams.report');
Route::get('/exams/{exam}/attempts/{attempt}/result', [StudentResultController::class, 'show'])->name('exams.result');
