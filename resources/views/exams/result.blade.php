@extends('layouts.app')

@section('title', ($result->user?->name ?? 'Student') . ' — Result')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('exams.report', $exam) }}">{{ $exam->title }}</a>
    </li>
    <li class="breadcrumb-item active">
        {{ $result->user?->name ?? 'Student' }} — Result
    </li>
@endsection

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-start justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0">
            {{ $result->user?->name ?? 'Student' }}'s Result
        </h4>
        <p class="text-muted mb-0" style="font-size:.85rem;">
            {{ $exam->title }} &mdash; Attempt #{{ $result->id }}
        </p>
    </div>
    <a href="{{ route('exams.report', $exam) }}"
       class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
        <i class="bi bi-arrow-left me-1"></i>Back to Report
    </a>
</div>

{{-- ── Summary stat cards ── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card bg-correct">
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="stat-value">{{ $result->correct ?? 0 }}</div>
                <div class="stat-label">Correct</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card bg-incorrect">
            <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
            <div>
                <div class="stat-value">{{ $result->incorrect ?? 0 }}</div>
                <div class="stat-label">Wrong</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card bg-skipped">
            <div class="stat-icon"><i class="bi bi-dash-circle-fill"></i></div>
            <div>
                <div class="stat-value">{{ $result->skip ?? 0 }}</div>
                <div class="stat-label">Skipped</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card bg-score">
            <div class="stat-icon"><i class="bi bi-award-fill"></i></div>
            <div>
                <div class="stat-value">{{ $result->score ?? 0 }}</div>
                <div class="stat-label">
                    Final Score{{ $exam->total_marks ? ' / ' . $exam->total_marks : '' }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── Score progress bar ── --}}
@if($exam->total_marks && $exam->total_marks > 0)
@php
    $pct        = min(100, round(($result->score / $exam->total_marks) * 100));
    $passed     = $exam->pass_marks && $result->score >= $exam->pass_marks;
    $barColor   = $pct >= 70 ? '#10b981' : ($pct >= 40 ? '#f59e0b' : '#ef4444');
@endphp
<div class="card mb-4">
    <div class="card-body py-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span style="font-size:.82rem;font-weight:600;color:#475569;">Score Progress</span>
            <div class="d-flex align-items-center gap-2">
                <span style="font-size:.82rem;color:#64748b;">{{ $result->score }} / {{ $exam->total_marks }}</span>
                @if($exam->pass_marks)
                <span class="status-pill {{ $passed ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">
                    <i class="bi bi-{{ $passed ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                    {{ $passed ? 'Passed' : 'Failed' }}
                </span>
                @endif
            </div>
        </div>
        <div class="progress" style="height:10px;border-radius:10px;background:#f1f5f9;">
            <div class="progress-bar" role="progressbar"
                 style="width:{{ $pct }}%;background:{{ $barColor }};border-radius:10px;transition:width .6s ease;">
            </div>
        </div>
        <div class="d-flex justify-content-between mt-1">
            <small class="text-muted">0</small>
            @if($exam->pass_marks)
            <small class="text-muted">Pass: {{ $exam->pass_marks }}</small>
            @endif
            <small class="text-muted">{{ $exam->total_marks }}</small>
        </div>
    </div>
</div>
@endif

{{-- ── Question-wise Breakdown ── --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-list-ol text-primary"></i>
            <span class="fw-semibold text-dark" style="font-size:.9rem;">Question-wise Breakdown</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <form method="GET" action="{{ route('exams.result', [$exam, $result]) }}" class="d-flex align-items-center gap-2">
                <label class="text-muted mb-0" style="font-size:.8rem;white-space:nowrap;">Per page</label>
                <select name="per_page" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                    @foreach([10, 25, 50, 100] as $opt)
                        <option value="{{ $opt }}" {{ $perPage == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                    @endforeach
                </select>
            </form>
            <span class="badge text-bg-light text-muted" style="font-size:.75rem;">
                {{ $answers->total() }} questions
            </span>
        </div>
    </div>
    <div class="card-body">

        @forelse($answers as $answer)
        @php
            $question  = $answer->questionBank;
            $status    = (int) $answer->answer_status;
            $options   = $question?->options ?? [];
            $correct   = collect($question?->correct_answers ?? []);
            $submitted = collect($answer->answer_submitted ?? []);
        @endphp

        <div class="question-card">
            {{-- Question header --}}
            <div class="q-header">
                <div class="q-number">{{ $answers->firstItem() + $loop->index }}</div>
                <div class="q-text">
                    {!! strip_tags($question?->title ?? 'Question not available') !!}
                </div>
                <div class="ms-auto flex-shrink-0 ps-2">
                    @if($status === 1)
                        <span class="status-pill" style="background:#dcfce7;color:#166534;">
                            <i class="bi bi-check-circle-fill"></i> Correct
                        </span>
                    @elseif($status === 2)
                        <span class="status-pill" style="background:#fee2e2;color:#991b1b;">
                            <i class="bi bi-x-circle-fill"></i> Wrong
                        </span>
                    @else
                        <span class="status-pill" style="background:#fef9c3;color:#854d0e;">
                            <i class="bi bi-dash-circle-fill"></i> Skipped
                        </span>
                    @endif
                </div>
            </div>

            {{-- Options --}}
            <div class="q-body">
                @if(!empty($options))
                    @foreach($options as $key => $text)
                    @php
                        $isCorrectOption   = $correct->contains($key);
                        $isSubmittedOption = $submitted->contains($key);

                        if ($isCorrectOption && $isSubmittedOption) {
                            $rowClass = 'option-correct';
                            $icon     = 'bi-check-circle-fill text-success';
                        } elseif ($isSubmittedOption && !$isCorrectOption) {
                            $rowClass = 'option-wrong';
                            $icon     = 'bi-x-circle-fill text-danger';
                        } elseif ($isCorrectOption) {
                            $rowClass = 'option-correct';
                            $icon     = 'bi-check-circle-fill text-success';
                        } else {
                            $rowClass = 'option-neutral';
                            $icon     = 'bi-circle text-muted';
                        }
                    @endphp
                    <div class="option-row {{ $rowClass }}">
                        <div class="option-key">{{ $key }}</div>
                        <span class="flex-grow-1">{!! strip_tags($text) !!}</span>
                        <i class="bi {{ $icon }}" style="font-size:.9rem;"></i>
                        @if($isSubmittedOption && !$isCorrectOption)
                            <span style="font-size:.7rem;font-weight:600;color:#991b1b;">Your answer</span>
                        @elseif($isCorrectOption && $isSubmittedOption)
                            <span style="font-size:.7rem;font-weight:600;color:#166534;">Your answer ✔</span>
                        @elseif($isCorrectOption)
                            <span style="font-size:.7rem;font-weight:600;color:#166534;">Correct answer</span>
                        @endif
                    </div>
                    @endforeach
                @else
                    {{-- NAT / no options --}}
                    <div class="row g-2">
                        <div class="col-md-6">
                            <div class="option-row {{ $status === 1 ? 'option-correct' : ($status === 2 ? 'option-wrong' : 'option-neutral') }}">
                                <span class="text-muted" style="font-size:.78rem;">Your answer:</span>
                                <span class="fw-medium">
                                    {{ $submitted->first() ?? '—' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="option-row option-correct">
                                <span class="text-muted" style="font-size:.78rem;">Correct answer:</span>
                                <span class="fw-medium">{{ $correct->first() ?? '—' }}</span>
                                <i class="bi bi-check-circle-fill text-success ms-auto"></i>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center py-4">
            <i class="bi bi-inbox text-muted" style="font-size:2rem;"></i>
            <p class="text-muted mt-2 mb-0">No answer records found for this attempt.</p>
        </div>
        @endforelse

    </div>

    {{-- Pagination --}}
    @if($answers->hasPages())
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">
            Showing {{ $answers->firstItem() }}–{{ $answers->lastItem() }} of {{ $answers->total() }} questions
        </small>
        {{ $answers->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
