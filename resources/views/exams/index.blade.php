@extends('layouts.app')

@section('title', 'All Exams')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0">All Exams</h4>
        <p class="text-muted mb-0" style="font-size:.85rem;">
            Select an exam to view its report and leaderboard
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="badge rounded-pill text-bg-primary px-3 py-2" style="font-size:.8rem;">
            {{ $exams->total() }} {{ Str::plural('Exam', $exams->total()) }}
        </span>
        <form method="GET" action="{{ route('exams.index') }}" class="d-flex align-items-center gap-2 flex-wrap">
            <select name="sort" class="form-select form-select-sm" style="width:160px;"
                    onchange="this.form.submit()">
                <option value="newest"  {{ $sort === 'newest' ? 'selected' : '' }}>Newest first</option>
                <option value="most"    {{ $sort === 'most'   ? 'selected' : '' }}>Most participants</option>
                <option value="least"   {{ $sort === 'least'  ? 'selected' : '' }}>Least participants</option>
            </select>
            <label class="text-muted mb-0" style="font-size:.82rem;white-space:nowrap;">Per page</label>
            <select name="per_page" class="form-select form-select-sm" style="width:75px;"
                    onchange="this.form.submit()">
                @foreach([10, 25, 50, 100] as $opt)
                <option value="{{ $opt }}" {{ $perPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </form>
    </div>
</div>

@if($exams->isEmpty())
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-journal-x text-muted" style="font-size:3rem;"></i>
            <p class="text-muted mt-3 mb-0">No exams found.</p>
        </div>
    </div>
@else
    <div class="row g-3 mb-4">
        @foreach($exams as $exam)
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body d-flex flex-column gap-2 p-4">
                    <div class="d-flex align-items-start justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#818cf8,#6366f1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="bi bi-file-earmark-text text-white"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-0 text-dark" style="font-size:.9rem;">
                                    {{ $exam->title }}
                                </h6>
                                <small class="text-muted">ID #{{ $exam->id }}</small>
                            </div>
                        </div>
                        <span class="badge" style="background:#ede9fe;color:#5b21b6;font-size:.72rem;white-space:nowrap;">
                            <i class="bi bi-people-fill me-1"></i>{{ $exam->participants_count }}
                        </span>
                    </div>

                    @if($exam->description)
                    <p class="text-muted mb-0" style="font-size:.82rem;line-height:1.5;">
                        {{ Str::limit($exam->description, 80) }}
                    </p>
                    @endif

                    <div class="d-flex flex-wrap gap-2 mt-1">
                        @if($exam->duration_minutes)
                        <span class="badge rounded-pill" style="background:#ede9fe;color:#5b21b6;font-size:.72rem;">
                            <i class="bi bi-clock me-1"></i>{{ $exam->duration_minutes }} min
                        </span>
                        @endif
                        @if($exam->total_marks)
                        <span class="badge rounded-pill" style="background:#dbeafe;color:#1e40af;font-size:.72rem;">
                            <i class="bi bi-star me-1"></i>{{ $exam->total_marks }} marks
                        </span>
                        @endif
                        @if($exam->pass_marks)
                        <span class="badge rounded-pill" style="background:#dcfce7;color:#166534;font-size:.72rem;">
                            <i class="bi bi-check-circle me-1"></i>Pass: {{ $exam->pass_marks }}
                        </span>
                        @endif
                    </div>

                    <div class="mt-auto pt-2 border-top d-flex gap-2">
                        <a href="{{ route('exams.questions', $exam) }}"
                           class="btn btn-sm flex-fill"
                           style="background:#f1f5f9;color:#475569;border-radius:8px;font-size:.82rem;">
                            <i class="bi bi-list-ol me-1"></i>Questions
                        </a>
                        <a href="{{ route('exams.report', $exam) }}"
                           class="btn btn-sm flex-fill"
                           style="background:var(--primary);color:#fff;border-radius:8px;font-size:.82rem;">
                            <i class="bi bi-bar-chart-line me-1"></i>Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($exams->hasPages())
    @php
        $current   = $exams->currentPage();
        $last      = $exams->lastPage();
        $window    = 2;
        $start     = max(1, $current - $window);
        $end       = min($last, $current + $window);
        $pageUrl   = fn($p) => $exams->appends(['per_page' => $perPage, 'sort' => $sort])->url($p);
    @endphp
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-1">
        <small class="text-muted">
            Showing {{ $exams->firstItem() }}–{{ $exams->lastItem() }} of {{ $exams->total() }} exams
        </small>
        <ul class="pagination pagination-sm mb-0">
            {{-- First --}}
            <li class="page-item {{ $current === 1 ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $pageUrl(1) }}" title="First">
                    <i class="bi bi-chevron-double-left"></i>
                </a>
            </li>
            {{-- Prev --}}
            <li class="page-item {{ $current === 1 ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $pageUrl($current - 1) }}" title="Previous">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>

            {{-- Page window --}}
            @for($p = $start; $p <= $end; $p++)
            <li class="page-item {{ $p === $current ? 'active' : '' }}">
                <a class="page-link" href="{{ $pageUrl($p) }}">{{ $p }}</a>
            </li>
            @endfor

            {{-- Next --}}
            <li class="page-item {{ $current === $last ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $pageUrl($current + 1) }}" title="Next">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>
            {{-- Last --}}
            <li class="page-item {{ $current === $last ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $pageUrl($last) }}" title="Last">
                    <i class="bi bi-chevron-double-right"></i>
                </a>
            </li>
        </ul>
    </div>
    @endif
@endif
@endsection
