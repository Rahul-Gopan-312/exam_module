@extends('layouts.app')

@section('title', 'All Questions')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0">All Questions</h4>
        <p class="text-muted mb-0" style="font-size:.85rem;">{{ $questions->total() }} distinct questions in the bank</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <form method="GET" action="{{ route('questions.index') }}" class="d-flex align-items-center gap-2">
            <input type="text" name="search" value="{{ $search }}"
                   class="form-control form-control-sm" placeholder="Search questions…" style="width:220px;">
            <input type="hidden" name="per_page" value="{{ $perPage }}">
            <button class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
                <i class="bi bi-search"></i>
            </button>
            @if($search)
            <a href="{{ route('questions.index', ['per_page' => $perPage]) }}"
               class="btn btn-sm btn-outline-danger" style="border-radius:8px;" title="Clear">
                <i class="bi bi-x-lg"></i>
            </a>
            @endif
        </form>
        <form method="GET" action="{{ route('questions.index') }}" class="d-flex align-items-center gap-2">
            <label class="text-muted mb-0" style="font-size:.82rem;white-space:nowrap;">Per page</label>
            <select name="per_page" class="form-select form-select-sm" style="width:75px;" onchange="this.form.submit()">
                @foreach([10, 25, 50, 100] as $opt)
                <option value="{{ $opt }}" {{ $perPage === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
            <input type="hidden" name="search" value="{{ $search }}">
        </form>
    </div>
</div>

@if($questions->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-inbox text-muted" style="font-size:3rem;"></i>
        <p class="text-muted mt-3 mb-0">{{ $search ? 'No questions matched your search.' : 'No questions found.' }}</p>
    </div>
</div>
@else

<div class="accordion" id="questionsAccordion">
    @foreach($questions as $q)
    @php
        $options = $q->options ?? [];
        $correct = collect($q->correct_answers ?? []);
        $num     = $questions->firstItem() + $loop->index;
    @endphp
    <div class="accordion-item mb-2" style="border-radius:10px;overflow:hidden;border:1px solid #e2e8f0;">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#q{{ $q->id }}"
                    style="font-size:.88rem;background:#f8fafc;gap:.75rem;">
                <span class="flex-shrink-0" style="background:var(--primary);color:#fff;border-radius:6px;width:26px;height:26px;display:flex;align-items:center;justify-content:center;font-size:.75rem;font-weight:700;">
                    {{ $num }}
                </span>
                <span class="flex-grow-1 text-dark fw-medium">{!! strip_tags($q->title ?? 'Question not available') !!}</span>
                <div class="d-flex align-items-center gap-2 flex-shrink-0 me-2">
                    @if($q->mark)
                    <span class="badge" style="background:#dbeafe;color:#1e40af;font-size:.7rem;">
                        {{ $q->mark }} mark{{ $q->mark != 1 ? 's' : '' }}
                    </span>
                    @endif
                    @if($q->negative_mark)
                    <span class="badge" style="background:#fee2e2;color:#991b1b;font-size:.7rem;">
                        -{{ $q->negative_mark }}
                    </span>
                    @endif
                    <span class="badge" style="background:#f1f5f9;color:#64748b;font-size:.7rem;">
                        {{ $correct->count() }} correct
                    </span>
                </div>
            </button>
        </h2>
        <div id="q{{ $q->id }}" class="accordion-collapse collapse" data-bs-parent="#questionsAccordion">
            <div class="accordion-body pt-2 pb-3" style="background:#fff;">
                @if(!empty($options))
                    @foreach($options as $key => $text)
                    @php $isCorrect = $correct->contains($key); @endphp
                    <div class="option-row {{ $isCorrect ? 'option-correct' : 'option-neutral' }} mb-1">
                        <div class="option-key">{{ $key }}</div>
                        <span class="flex-grow-1">{!! strip_tags($text) !!}</span>
                        @if($isCorrect)
                            <i class="bi bi-check-circle-fill text-success" style="font-size:.9rem;"></i>
                            <span style="font-size:.7rem;font-weight:600;color:#166534;">Correct</span>
                        @endif
                    </div>
                    @endforeach
                @else
                    <div class="option-row option-correct">
                        <span class="text-muted" style="font-size:.78rem;">Correct answer:</span>
                        <span class="fw-medium">{{ strip_tags($correct->implode(', ')) ?: '—' }}</span>
                        <i class="bi bi-check-circle-fill text-success ms-auto"></i>
                    </div>
                @endif

                @if($q->solution)
                <div class="mt-3 p-3" style="background:#fefce8;border-radius:8px;border:1px solid #fde68a;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-lightbulb-fill" style="color:#d97706;font-size:.85rem;"></i>
                        <span style="font-size:.78rem;font-weight:600;color:#92400e;">Solution</span>
                    </div>
                    <p class="mb-0" style="font-size:.82rem;color:#78350f;">{!! strip_tags($q->solution) !!}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
@if($questions->hasPages())
@php
    $current = $questions->currentPage();
    $last    = $questions->lastPage();
    $start   = max(1, $current - 2);
    $end     = min($last, $current + 2);
    $pageUrl = fn($p) => $questions->appends(['per_page' => $perPage, 'search' => $search])->url($p);
@endphp
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
    <small class="text-muted">
        Showing {{ $questions->firstItem() }}–{{ $questions->lastItem() }} of {{ $questions->total() }} questions
    </small>
    <ul class="pagination pagination-sm mb-0">
        <li class="page-item {{ $current === 1 ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $pageUrl(1) }}" title="First"><i class="bi bi-chevron-double-left"></i></a>
        </li>
        <li class="page-item {{ $current === 1 ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $pageUrl($current - 1) }}" title="Previous"><i class="bi bi-chevron-left"></i></a>
        </li>
        @for($p = $start; $p <= $end; $p++)
        <li class="page-item {{ $p === $current ? 'active' : '' }}">
            <a class="page-link" href="{{ $pageUrl($p) }}">{{ $p }}</a>
        </li>
        @endfor
        <li class="page-item {{ $current === $last ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $pageUrl($current + 1) }}" title="Next"><i class="bi bi-chevron-right"></i></a>
        </li>
        <li class="page-item {{ $current === $last ? 'disabled' : '' }}">
            <a class="page-link" href="{{ $pageUrl($last) }}" title="Last"><i class="bi bi-chevron-double-right"></i></a>
        </li>
    </ul>
</div>
@endif

@endif
@endsection
