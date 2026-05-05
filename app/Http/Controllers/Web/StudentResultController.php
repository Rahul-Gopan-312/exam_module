<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Services\StudentResultService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class StudentResultController extends Controller
{
    public function __construct(private StudentResultService $service) {}

    public function show(Request $request, Exam $exam, int $attempt): View|RedirectResponse
    {
        try {
            $perPage = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 10;
            ['attempt' => $result, 'answers' => $answers] = $this->service->getResult($exam, $attempt, $perPage);

            return view('exams.result', compact('exam', 'result', 'answers', 'perPage'));
        } catch (ModelNotFoundException $e) {
            return redirect()->route('exams.report', $exam)
                ->with('error', $e->getMessage());
        } catch (Throwable $e) {
            report($e);
            return redirect()->route('exams.report', $exam)
                ->with('error', 'Something went wrong while loading the result.');
        }
    }
}
