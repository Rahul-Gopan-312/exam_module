<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\QuestionBank;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class QuestionController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $perPage = in_array((int) $request->per_page, [10, 25, 50, 100]) ? (int) $request->per_page : 10;
            $search  = $request->input('search', '');

            $questions = QuestionBank::when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
                ->orderByDesc('created_at')
                ->paginate($perPage);

            return view('questions.index', compact('questions', 'perPage', 'search'));
        } catch (Throwable $e) {
            report($e);
            return redirect()->route('exams.index')
                ->with('error', 'Something went wrong while loading questions.');
        }
    }
}
