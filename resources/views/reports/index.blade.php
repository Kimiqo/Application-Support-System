@extends('layouts.app')

@section('content')

<style>
    :root {
        --indigo-50:  #eef2ff;
        --indigo-100: #e0e7ff;
        --indigo-400: #818cf8;
        --indigo-500: #6366f1;
        --indigo-600: #4f46e5;
        --indigo-700: #4338ca;
        --emerald-100:#d1fae5;
        --emerald-600:#059669;
        --amber-100:  #fef3c7;
        --amber-600:  #d97706;
        --slate-50:   #f8fafc;
        --slate-100:  #f1f5f9;
        --slate-200:  #e2e8f0;
        --slate-300:  #cbd5e1;
        --slate-400:  #94a3b8;
        --slate-500:  #64748b;
        --slate-600:  #475569;
        --slate-700:  #334155;
        --slate-800:  #1e293b;
        --slate-900:  #0f172a;
    }

    .rpt-hero {
        background: linear-gradient(135deg, var(--slate-900) 0%, var(--indigo-700) 100%);
        border-radius: 1.25rem;
        padding: 1.75rem 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .rpt-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 90% 10%, rgba(139,92,246,.35) 0%, transparent 60%);
        pointer-events: none;
    }

    .rpt-card {
        background: #fff;
        border: 1px solid var(--slate-200);
        border-radius: 1.25rem;
        box-shadow: 0 1px 3px rgba(0,0,0,.06);
        overflow: hidden;
    }

    /* Date filter form */
    .date-filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: flex-end;
        padding: 1.5rem;
    }
    .filter-field { display: flex; flex-direction: column; gap: .375rem; }
    .filter-label {
        font-size: .8125rem;
        font-weight: 600;
        color: var(--slate-600);
        letter-spacing: .02em;
    }
    .filter-input {
        background: var(--slate-50);
        border: 1.5px solid var(--slate-200);
        border-radius: .75rem;
        padding: .5625rem .875rem;
        font-size: .875rem;
        color: var(--slate-900);
        outline: none;
        transition: border-color .15s, box-shadow .15s;
        min-width: 10rem;
    }
    .filter-input:focus {
        border-color: var(--indigo-400);
        box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        background: #fff;
    }
    .btn-run {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        background: var(--indigo-600);
        color: #fff;
        border: none;
        border-radius: .875rem;
        padding: .625rem 1.375rem;
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s, transform .1s;
        white-space: nowrap;
    }
    .btn-run:hover  { background: var(--indigo-700); transform: translateY(-1px); }
    .btn-run:active { transform: translateY(0); }

    /* Results bar */
    .results-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.5rem;
        background: var(--slate-50);
        border-top: 1px solid var(--slate-200);
        border-bottom: 1px solid var(--slate-200);
        gap: 1rem;
        flex-wrap: wrap;
    }
    .results-count {
        font-size: .8125rem;
        font-weight: 600;
        color: var(--slate-500);
    }
    .results-range {
        font-size: .8125rem;
        color: var(--slate-400);
        display: flex;
        align-items: center;
        gap: .375rem;
    }
    .range-badge {
        background: var(--indigo-100);
        color: var(--indigo-600);
        border-radius: .5rem;
        padding: .2rem .625rem;
        font-weight: 600;
        font-size: .75rem;
    }

    /* Table */
    .rpt-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
    .rpt-table thead {
        background: var(--slate-900);
        color: #fff;
    }
    .rpt-table th {
        padding: .875rem 1.25rem;
        text-align: left;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .rpt-table tbody tr {
        border-bottom: 1px solid var(--slate-100);
        transition: background .12s;
    }
    .rpt-table tbody tr:last-child { border-bottom: none; }
    .rpt-table tbody tr:hover { background: var(--slate-50); }
    .rpt-table td {
        padding: .875rem 1.25rem;
        color: var(--slate-700);
        vertical-align: middle;
    }
    .rpt-table .td-title {
        font-weight: 700;
        color: var(--slate-900);
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .rpt-table .td-meta { color: var(--slate-400); font-size: .8rem; }
    .rpt-table .td-remark {
        color: var(--slate-500);
        max-width: 260px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Status badges */
    .badge-done    { display:inline-flex; align-items:center; gap:.25rem; background:var(--emerald-100); color:var(--emerald-600); border-radius:999px; padding:.2rem .625rem; font-size:.7rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; }
    .badge-pending { display:inline-flex; align-items:center; gap:.25rem; background:var(--amber-100);   color:var(--amber-600);   border-radius:999px; padding:.2rem .625rem; font-size:.7rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase; }

    /* User chip */
    .user-chip {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
    }
    .user-avatar-sm {
        width: 1.625rem;
        height: 1.625rem;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        font-size: .65rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Empty state */
    .rpt-empty {
        text-align: center;
        padding: 3rem 1rem;
        color: var(--slate-400);
    }
    .rpt-empty svg { margin: 0 auto 1rem; }
    .rpt-empty p { font-size: .9375rem; }

    /* Prompt state (before running) */
    .rpt-prompt {
        text-align: center;
        padding: 3rem 1rem;
        color: var(--slate-400);
    }
    .rpt-prompt svg { margin: 0 auto 1rem; }

    /* Pagination override for reports */
    .rpt-pagination { padding: 1rem 1.5rem; border-top: 1px solid var(--slate-200); }
</style>

<div style="display:flex; flex-direction:column; gap:1.25rem;">

    {{-- Hero --}}
    <div class="rpt-hero">
        <div style="position:relative; z-index:1;">
            <h1 style="font-size:1.5rem; font-weight:700; letter-spacing:-.02em; margin:0 0 .375rem;">Reports</h1>
            <p style="font-size:.875rem; color:rgba(255,255,255,.6); margin:0;">Audit activity updates over any custom date range.</p>
        </div>
    </div>

    {{-- Filter card --}}
    <div class="rpt-card">
        <form action="{{ route('reports.index') }}" method="GET" class="date-filter-form">
            <div class="filter-field">
                <label class="filter-label" for="rpt-start">Start Date</label>
                <input class="filter-input" type="date" id="rpt-start" name="start" value="{{ $start ?? '' }}" required>
            </div>
            <div class="filter-field">
                <label class="filter-label" for="rpt-end">End Date</label>
                <input class="filter-input" type="date" id="rpt-end" name="end" value="{{ $end ?? '' }}" required>
            </div>
            <button type="submit" class="btn-run">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m16.5 16.5 3.5 3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Run Report
            </button>
        </form>

        {{-- Results --}}
        @if(isset($results))
            @if($results->isNotEmpty())
                <div class="results-bar">
                    <p class="results-count">{{ $results->total() }} result{{ $results->total() !== 1 ? 's' : '' }} found</p>
                    @if($start && $end)
                        <div class="results-range">
                            Showing
                            <span class="range-badge">{{ \Illuminate\Support\Carbon::parse($start)->format('M j, Y') }}</span>
                            to
                            <span class="range-badge">{{ \Illuminate\Support\Carbon::parse($end)->format('M j, Y') }}</span>
                        </div>
                    @endif
                </div>

                <div style="overflow-x:auto;">
                    <table class="rpt-table">
                        <thead>
                            <tr>
                                <th>Date / Time</th>
                                <th>Activity</th>
                                <th>Status</th>
                                <th>Remark</th>
                                <th>Updated By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results as $row)
                                <tr>
                                    <td class="td-meta" style="white-space:nowrap;">
                                        <p style="font-size:.8125rem; font-weight:600; color:var(--slate-700); margin:0;">{{ $row->created_at->format('M j, Y') }}</p>
                                        <p style="font-size:.75rem; color:var(--slate-400); margin:.1rem 0 0;">{{ $row->created_at->format('H:i') }}</p>
                                    </td>
                                    <td class="td-title">{{ $row->activity->title ?? '—' }}</td>
                                    <td>
                                        @if($row->status === 'done')
                                            <span class="badge-done">✓ Done</span>
                                        @else
                                            <span class="badge-pending">⏳ Pending</span>
                                        @endif
                                    </td>
                                    <td class="td-remark">{{ $row->remark ?? '—' }}</td>
                                    <td>
                                        <div class="user-chip">
                                            <div class="user-avatar-sm">{{ strtoupper(substr($row->user?->name ?? '?', 0, 2)) }}</div>
                                            <span style="font-size:.8125rem; font-weight:500; color:var(--slate-700);">{{ $row->user?->name ?? 'Unknown' }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="rpt-pagination">
                    {{ $results->appends(request()->query())->links() }}
                </div>

            @else
                <div class="rpt-empty">
                    <svg width="48" height="48" fill="none" viewBox="0 0 24 24" style="color:var(--slate-300)"><path d="M9 17H7A5 5 0 0 1 7 7h2M15 7h2a5 5 0 0 1 0 10h-2M8 12h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    <p>No activity updates found for the selected date range.</p>
                </div>
            @endif
        @else
            <div class="rpt-prompt">
                <svg width="48" height="48" fill="none" viewBox="0 0 24 24" style="color:var(--slate-200)"><rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <p>Select a date range above and run the report.</p>
            </div>
        @endif
    </div>

</div>
@endsection
