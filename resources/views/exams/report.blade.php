@extends('layouts.app')

@section('title', $exam->title . ' — Report')

@section('breadcrumb')
    <li class="breadcrumb-item active">{{ $exam->title }}</li>
@endsection

@section('content')

{{-- Page header --}}
<div class="d-flex align-items-start justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold text-dark mb-0">{{ $exam->title }}</h4>
        <p class="text-muted mb-0" style="font-size:.85rem;">
            Exam Report &amp; Leaderboard
        </p>
    </div>
    <a href="{{ route('exams.index') }}" class="btn btn-sm btn-outline-secondary" style="border-radius:8px;">
        <i class="bi bi-arrow-left me-1"></i>Back to Exams
    </a>
</div>

{{-- Exam meta strip --}}
<div class="card mb-4">
    <div class="card-body py-3">
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3">
                <div class="text-muted" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Duration</div>
                <div class="fw-semibold text-dark">{{ $exam->duration_minutes ?? '—' }} min</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Total Marks</div>
                <div class="fw-semibold text-dark">{{ $exam->total_marks ?? '—' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Pass Marks</div>
                <div class="fw-semibold text-dark">{{ $exam->pass_marks ?? '—' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-muted" style="font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Total Attempts</div>
                <div class="fw-semibold text-dark">{{ $attempts->total() }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    {{-- ── Left: Student Report Table ── --}}
    <div class="col-12 col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-people text-primary"></i>
                    <span class="fw-semibold text-dark" style="font-size:.9rem;">Student Results</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <form method="GET" action="{{ route('exams.report', $exam) }}" class="d-flex align-items-center gap-2">
                        <label class="text-muted mb-0" style="font-size:.8rem;white-space:nowrap;">Per page</label>
                        <select name="per_page" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                            @foreach([10, 25, 50, 100] as $opt)
                                <option value="{{ $opt }}" {{ $perPage == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </form>
                    <span class="badge text-bg-light text-muted" style="font-size:.75rem;">
                        {{ $attempts->total() }} students
                    </span>
                </div>
            </div>

            @if($attempts->isEmpty())
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size:2.5rem;"></i>
                <p class="text-muted mt-3 mb-0">No submissions yet for this exam.</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th class="text-center">Correct</th>
                            <th class="text-center">Wrong</th>
                            <th class="text-center">Skipped</th>
                            <th class="text-center">Score</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attempts as $attempt)
                        <tr>
                            <td class="text-muted" style="font-size:.8rem;">
                                {{ ($attempts->currentPage() - 1) * $attempts->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar">
                                        {{ strtoupper(substr($attempt->user?->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-medium text-dark" style="font-size:.875rem;">
                                            {{ $attempt->user?->name ?? 'Unknown' }}
                                        </div>
                                        <div class="text-muted" style="font-size:.75rem;">
                                            {{ $attempt->user?->email ?? '' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-correct rounded-pill px-2">
                                    <i class="bi bi-check-lg me-1"></i>{{ $attempt->correct ?? 0 }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-incorrect rounded-pill px-2">
                                    <i class="bi bi-x-lg me-1"></i>{{ $attempt->incorrect ?? 0 }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-skipped rounded-pill px-2">
                                    <i class="bi bi-dash me-1"></i>{{ $attempt->skip ?? 0 }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold text-primary">{{ $attempt->score ?? 0 }}</span>
                                @if($exam->total_marks)
                                <span class="text-muted" style="font-size:.75rem;">/ {{ $exam->total_marks }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('exams.result', [$exam, $attempt->id]) }}"
                                   class="btn btn-sm"
                                   style="background:#ede9fe;color:#5b21b6;border-radius:7px;font-size:.78rem;white-space:nowrap;">
                                    <i class="bi bi-eye me-1"></i>View Result
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($attempts->hasPages())
            <div class="card-footer bg-white border-top d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
                <small class="text-muted">
                    Showing {{ $attempts->firstItem() }}–{{ $attempts->lastItem() }}
                    of {{ $attempts->total() }} students
                </small>
                {{ $attempts->appends(['per_page' => $perPage])->links('pagination::bootstrap-5') }}
            </div>
            @endif
            @endif
        </div>
    </div>

    {{-- ── Right: Leaderboard ── --}}
    <div class="col-12 col-xl-4">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center gap-2">
                <i class="bi bi-trophy text-warning"></i>
                <span class="fw-semibold text-dark" style="font-size:.9rem;">Top 10 Leaderboard</span>
            </div>
            <div class="card-body p-0">
                @if($leaderboard->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-trophy text-muted" style="font-size:2rem;"></i>
                    <p class="text-muted mt-2 mb-0" style="font-size:.85rem;">No data yet.</p>
                </div>
                @else
                <ul class="list-group list-group-flush">
                    @foreach($leaderboard as $entry)
                    @php $rank = $loop->iteration; @endphp
                    <li class="list-group-item px-4 py-3 d-flex align-items-center gap-3
                        {{ $rank === 1 ? 'bg-warning bg-opacity-10' : '' }}">

                        {{-- Rank --}}
                        <div style="width:28px;text-align:center;flex-shrink:0;">
                            @if($rank === 1)
                                <i class="bi bi-trophy-fill" style="color:#f59e0b;font-size:1.1rem;"></i>
                            @elseif($rank === 2)
                                <i class="bi bi-trophy-fill" style="color:#94a3b8;font-size:1rem;"></i>
                            @elseif($rank === 3)
                                <i class="bi bi-trophy-fill" style="color:#b45309;font-size:.95rem;"></i>
                            @else
                                <span class="text-muted fw-semibold" style="font-size:.85rem;">{{ $rank }}</span>
                            @endif
                        </div>

                        {{-- Avatar + Name --}}
                        <div class="avatar" style="{{ $rank === 1 ? 'background:linear-gradient(135deg,#fbbf24,#f59e0b);' : '' }}">
                            {{ strtoupper(substr($entry->user?->name ?? '?', 0, 1)) }}
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-medium text-dark text-truncate" style="font-size:.875rem;">
                                {{ $entry->user?->name ?? 'Unknown' }}
                            </div>
                            <div class="text-muted" style="font-size:.72rem;">
                                {{ $entry->correct ?? 0 }} correct &bull; {{ $entry->skip ?? 0 }} skipped
                            </div>
                        </div>

                        {{-- Score --}}
                        <div class="text-end flex-shrink-0">
                            <div class="fw-bold {{ $rank === 1 ? 'text-warning' : 'text-primary' }}"
                                 style="font-size:1rem;">
                                {{ $entry->score ?? 0 }}
                            </div>
                            <div class="text-muted" style="font-size:.7rem;">pts</div>
                        </div>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
