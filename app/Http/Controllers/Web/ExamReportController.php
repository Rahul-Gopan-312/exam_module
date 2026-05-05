<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\QuestionBank;
use App\Services\ExamReportService;
use App\Services\LeaderboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ExamReportController extends Controller
{
    public function __construct(
        private ExamReportService $reportService,
        private LeaderboardService $leaderboardService,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        try {
            $perPage = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 10;
            $sort    = $request->input('sort', 'newest');

            $exams = Exam::withParticipantsCount()
                ->when($sort === 'most',   fn($q) => $q->orderByDesc('participants_count'))
                ->when($sort === 'least',  fn($q) => $q->orderBy('participants_count'))
                ->when($sort === 'newest', fn($q) => $q->orderByDesc('created_at'))
                ->paginate($perPage);

            return view('exams.index', compact('exams', 'perPage', 'sort'));
        } catch (Throwable $e) {
            report($e);
            return redirect()->back()->with('error', 'Something went wrong while loading exams.');
        }
    }

    public function questions(Request $request, Exam $exam): View|RedirectResponse
    {
        try {
            $perPage   = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 10;
            $questionIds = $exam->examQuestions()
                ->distinct('question_id')
                ->pluck('question_id');

            $questions = QuestionBank::whereIn('id', $questionIds)
                ->orderBy('id')
                ->paginate($perPage);

            return view('exams.questions', compact('exam', 'questions', 'perPage'));
        } catch (Throwable $e) {
            report($e);
            return redirect()->route('exams.index')
                ->with('error', 'Something went wrong while loading questions.');
        }
    }

    public function report(Request $request, Exam $exam): View|RedirectResponse
    {
        try {
            $perPage     = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 15;
            $attempts    = $this->reportService->getAttemptsByExam($exam, $perPage);
            $leaderboard = $this->leaderboardService->getTopTen($exam);

            return view('exams.report', compact('exam', 'attempts', 'leaderboard', 'perPage'));
        } catch (Throwable $e) {
            report($e);
            return redirect()->route('exams.index')
                ->with('error', 'Something went wrong while loading the report.');
        }
    }
}
