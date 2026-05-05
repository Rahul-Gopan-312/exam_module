<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExamAttemptResource;
use App\Http\Resources\ExamResource;
use App\Models\Exam;
use App\Services\ExamReportService;
use App\Services\LeaderboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Throwable;

class ExamReportController extends Controller
{
    public function __construct(
        private ExamReportService $reportService,
        private LeaderboardService $leaderboardService,
    ) {}

    public function index(): AnonymousResourceCollection|JsonResponse
    {
        try {
            return ExamResource::collection(Exam::all());
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function report(Exam $exam): AnonymousResourceCollection|JsonResponse
    {
        try {
            $attempts = $this->reportService->getAttemptsByExam($exam);

            return ExamAttemptResource::collection($attempts);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }

    public function leaderboard(Exam $exam): AnonymousResourceCollection|JsonResponse
    {
        try {
            $topTen = $this->leaderboardService->getTopTen($exam);

            return ExamAttemptResource::collection($topTen);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => 'Something went wrong.'], 500);
        }
    }
}
