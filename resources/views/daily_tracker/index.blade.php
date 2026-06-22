@extends('layouts.app')

@section('content')

{{-- ============================================================
     DAILY TRACKER — Premium Timeline View
     ============================================================ --}}

<style>
    /* ── Tokens ──────────────────────────────────────────── */
    :root {
        --indigo-50:  #eef2ff;
        --indigo-100: #e0e7ff;
        --indigo-400: #818cf8;
        --indigo-500: #6366f1;
        --indigo-600: #4f46e5;
        --indigo-700: #4338ca;
        --violet-500: #8b5cf6;
        --violet-600: #7c3aed;
        --emerald-100:#d1fae5;
        --emerald-600:#059669;
        --amber-100:  #fef3c7;
        --amber-600:  #d97706;
        --rose-100:   #ffe4e6;
        --rose-600:   #e11d48;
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
        --slate-950:  #020617;
    }

    /* ── Base card ───────────────────────────────────────── */
    .dt-card {
        background: rgba(255, 255, 255, 0.6);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 1.25rem;
        box-shadow: 0 8px 30px rgba(0,0,0,0.04);
    }

    /* ── Hero header ─────────────────────────────────────── */
    .dt-hero {
        background: linear-gradient(135deg, var(--slate-900) 0%, var(--indigo-700) 100%);
        border-radius: 1.25rem;
        padding: 1.75rem 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .dt-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 80% 0%, rgba(139,92,246,.35) 0%, transparent 65%);
        pointer-events: none;
    }

    /* ── Stat pill ───────────────────────────────────────── */
    .stat-pill {
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.14);
        border-radius: .75rem;
        padding: .75rem 1.25rem;
        min-width: 110px;
        text-align: center;
        backdrop-filter: blur(8px);
    }

    /* ── Date navigator ──────────────────────────────────── */
    .date-nav {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: .875rem;
        padding: .375rem .5rem;
        backdrop-filter: blur(8px);
    }
    .date-nav a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border-radius: .5rem;
        color: rgba(255,255,255,.7);
        font-size: 1rem;
        line-height: 1;
        text-decoration: none;
        transition: background .15s, color .15s;
    }
    .date-nav a:hover { background: rgba(255,255,255,.15); color: #fff; }
    .date-nav input[type="date"] {
        background: transparent;
        border: none;
        color: #fff;
        font-size: .875rem;
        font-weight: 500;
        outline: none;
        cursor: pointer;
        width: 9rem;
        color-scheme: dark;
    }

    /* ── Search input ────────────────────────────────────── */
    .dt-search {
        position: relative;
    }
    .dt-search input {
        width: 100%;
        background: var(--slate-50);
        border: 1px solid var(--slate-200);
        border-radius: .875rem;
        padding: .625rem 1rem .625rem 2.5rem;
        font-size: .875rem;
        color: var(--slate-900);
        transition: border-color .15s, box-shadow .15s;
        outline: none;
    }
    .dt-search input:focus {
        border-color: var(--indigo-400);
        box-shadow: 0 0 0 3px rgba(99,102,241,.12);
    }
    .dt-search-icon {
        position: absolute;
        left: .75rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--slate-400);
        pointer-events: none;
    }

    /* ── Activity group card ─────────────────────────────── */
    .activity-group {
        background: #fff;
        border: 1px solid var(--slate-200);
        border-radius: 1.125rem;
        overflow: hidden;
        transition: box-shadow .2s;
    }
    .activity-group:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,.08);
    }
    .activity-group-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        background: var(--slate-50);
        border-bottom: 1px solid var(--slate-200);
    }
    .activity-icon {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: .625rem;
        background: var(--indigo-100);
        color: var(--indigo-600);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .875rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    /* ── Timeline entries ────────────────────────────────── */
    .timeline-list {
        padding: 0;
        margin: 0;
        list-style: none;
    }
    .timeline-entry {
        display: flex;
        gap: 1rem;
        padding: .875rem 1.25rem;
        border-bottom: 1px solid var(--slate-100);
        align-items: flex-start;
        animation: slideIn .25s ease both;
    }
    .timeline-entry:last-child { border-bottom: none; }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Avatar ──────────────────────────────────────────── */
    .user-avatar {
        width: 2rem;
        height: 2rem;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--indigo-500), var(--violet-500));
        color: #fff;
        font-size: .75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        letter-spacing: 0;
    }

    /* ── Status badge ────────────────────────────────────── */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        padding: .2rem .6rem;
        border-radius: 999px;
    }
    .badge-done    { background: var(--emerald-100); color: var(--emerald-600); }
    .badge-pending { background: var(--amber-100);   color: var(--amber-600); }

    /* ── No-update chip ──────────────────────────────────── */
    .no-update-chip {
        padding: .75rem 1.25rem;
        display: flex;
        align-items: center;
        gap: .75rem;
        color: var(--slate-400);
        font-size: .8125rem;
        font-style: italic;
    }

    /* ── Log button ──────────────────────────────────────── */
    .btn-log {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        background: var(--indigo-600);
        color: #fff;
        border: none;
        border-radius: .625rem;
        padding: .375rem .875rem;
        font-size: .8125rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s, transform .1s;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-log:hover   { background: var(--indigo-700); transform: translateY(-1px); }
    .btn-log:active  { transform: translateY(0); }

    /* ── Primary button ──────────────────────────────────── */
    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        background: var(--indigo-600);
        color: #fff;
        border: none;
        border-radius: .875rem;
        padding: .625rem 1.25rem;
        font-size: .875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s;
        text-decoration: none;
    }
    .btn-primary:hover { background: var(--indigo-700); }

    /* ══════════════════════════════════════════════════════
       MODAL
       ══════════════════════════════════════════════════════ */
    #log-modal {
        border: none;
        border-radius: 1.375rem;
        padding: 0;
        max-width: 30rem;
        width: calc(100vw - 2rem);
        box-shadow: 0 25px 60px rgba(0,0,0,.25), 0 0 0 1px rgba(0,0,0,.06);
        overflow: hidden;
        outline: none;
        /* Force true viewport centering regardless of sidebar layout */
        position: fixed;
        inset: 0;
        margin: auto;
        height: fit-content;
    }
    #log-modal::backdrop {
        background: rgba(15,23,42,.55);
        backdrop-filter: blur(4px);
    }
    #log-modal[open] {
        animation: modalIn .22s cubic-bezier(.22,1,.36,1) both;
    }
    @keyframes modalIn {
        from { opacity:0; transform: scale(.94) translateY(12px); }
        to   { opacity:1; transform: scale(1)  translateY(0); }
    }
    .modal-header {
        background: linear-gradient(135deg, var(--slate-900), var(--indigo-700));
        padding: 1.25rem 1.5rem;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .modal-body { padding: 1.5rem; }
    .modal-footer {
        padding: 1rem 1.5rem;
        background: var(--slate-50);
        border-top: 1px solid var(--slate-200);
        display: flex;
        justify-content: flex-end;
        gap: .75rem;
    }
    .modal-close {
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        color: #fff;
        border-radius: .5rem;
        width: 2rem;
        height: 2rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 1.125rem;
        line-height: 1;
        transition: background .15s;
    }
    .modal-close:hover { background: rgba(255,255,255,.25); }

    /* ── Form fields inside modal ────────────────────────── */
    .form-group { margin-bottom: 1rem; }
    .form-label {
        display: block;
        font-size: .8125rem;
        font-weight: 600;
        color: var(--slate-700);
        margin-bottom: .375rem;
    }
    .form-control {
        width: 100%;
        background: var(--slate-50);
        border: 1.5px solid var(--slate-200);
        border-radius: .625rem;
        padding: .5625rem .875rem;
        font-size: .875rem;
        color: var(--slate-900);
        outline: none;
        transition: border-color .15s, box-shadow .15s;
        box-sizing: border-box;
    }
    .form-control:focus {
        border-color: var(--indigo-400);
        box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        background: #fff;
    }
    textarea.form-control { resize: vertical; min-height: 80px; }

    /* ── Status toggle ───────────────────────────────────── */
    .status-toggle {
        display: flex;
        gap: .5rem;
        margin-top: .25rem;
    }
    .status-toggle input[type="radio"] { display: none; }
    .status-toggle label {
        flex: 1;
        text-align: center;
        padding: .5rem 0;
        border-radius: .625rem;
        border: 1.5px solid var(--slate-200);
        font-size: .8125rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s;
        color: var(--slate-500);
        background: var(--slate-50);
    }
    .status-toggle label.active-pending {
        background: var(--amber-100);
        border-color: var(--amber-600);
        color: var(--amber-600);
    }
    .status-toggle label.active-done {
        background: var(--emerald-100);
        border-color: var(--emerald-600);
        color: var(--emerald-600);
    }

    /* ── Cancel btn ──────────────────────────────────────── */
    .btn-ghost {
        display: inline-flex;
        align-items: center;
        background: transparent;
        border: 1.5px solid var(--slate-200);
        color: var(--slate-600);
        border-radius: .75rem;
        padding: .5rem 1rem;
        font-size: .875rem;
        font-weight: 500;
        cursor: pointer;
        transition: all .15s;
    }
    .btn-ghost:hover {
        background: var(--slate-100);
        border-color: var(--slate-300);
    }

    /* ── Flash ───────────────────────────────────────────── */
    .flash-success {
        background: var(--emerald-100);
        border: 1px solid #6ee7b7;
        color: var(--emerald-600);
        border-radius: .875rem;
        padding: .875rem 1.25rem;
        font-size: .875rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: .625rem;
        animation: slideIn .3s ease both;
    }

    /* ── Empty state ─────────────────────────────────────── */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: var(--slate-400);
    }
    .empty-state svg { margin: 0 auto 1rem; }
    .empty-state p { font-size: .9375rem; }

    /* ── Responsive ──────────────────────────────────────── */
    @media (max-width: 640px) {
        .dt-hero { padding: 1.25rem; }
        .stat-pills { flex-wrap: wrap; }
    }
</style>

<div style="display:flex; flex-direction:column; gap:1.25rem;">

    {{-- ── Flash Message ───────────────────────────────────────── --}}
    @if(session('success'))
        <div class="flash-success" role="alert">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="m7 12 3.5 3.5L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Hero Header ──────────────────────────────────────────── --}}
    <div class="dt-hero">
        <div style="position:relative; z-index:1;">
            <div style="display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:1.25rem;">
                <div>
                    <div style="display:flex; align-items:center; gap:.625rem; margin-bottom:.375rem;">
                        <h1 style="font-size:1.5rem; font-weight:700; letter-spacing:-.02em; margin:0;">Daily Tracker</h1>
                        <span style="background:rgba(52,211,153,.2); border:1px solid rgba(52,211,153,.35); color:#6ee7b7; border-radius:999px; padding:.15rem .625rem; font-size:.7rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase;">● Live</span>
                    </div>
                    <p style="font-size:.875rem; color:rgba(255,255,255,.6); margin:0;">Track today's activity updates, handovers, and outstanding tasks.</p>
                </div>

                {{-- Date Navigator --}}
                <form id="date-form" action="{{ route('daily-tracker.index') }}" method="GET">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <div class="date-nav">
                        <a href="{{ route('daily-tracker.index', ['date' => \Illuminate\Support\Carbon::parse($date)->subDay()->toDateString(), 'search' => $search]) }}" title="Previous day">&#8592;</a>
                        <input id="date-input" type="date" name="date" value="{{ $date }}" onchange="document.getElementById('date-form').submit()" title="Select date">
                        <a href="{{ route('daily-tracker.index', ['date' => \Illuminate\Support\Carbon::parse($date)->addDay()->toDateString(), 'search' => $search]) }}" title="Next day">&#8594;</a>
                    </div>
                </form>
            </div>

            {{-- Stats ──────────────────────────────────────────── --}}
            <div class="stat-pills" style="display:flex; gap:.75rem; margin-top:1.25rem; flex-wrap:wrap;">
                <div class="stat-pill">
                    <p style="font-size:.7rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.5); margin:0 0 .375rem;">Done</p>
                    <p style="font-size:1.75rem; font-weight:700; margin:0; color:#6ee7b7;">{{ $completedToday }}</p>
                </div>
                <div class="stat-pill">
                    <p style="font-size:.7rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.5); margin:0 0 .375rem;">Pending</p>
                    <p style="font-size:1.75rem; font-weight:700; margin:0; color:#fcd34d;">{{ $pendingToday }}</p>
                </div>
                <div class="stat-pill">
                    <p style="font-size:.7rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.5); margin:0 0 .375rem;">Not Updated</p>
                    <p style="font-size:1.75rem; font-weight:700; margin:0; color:#fca5a5;">{{ $notUpdatedToday }}</p>
                </div>
                <div class="stat-pill">
                    <p style="font-size:.7rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.5); margin:0 0 .375rem;">Total</p>
                    <p style="font-size:1.75rem; font-weight:700; margin:0; color:rgba(255,255,255,.9);">{{ $totalActivities }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Toolbar: search + log button ─────────────────────────── --}}
    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:.875rem;">
        <form id="search-form" action="{{ route('daily-tracker.index') }}" method="GET" style="flex:1; min-width:200px; max-width:360px;">
            <input type="hidden" name="date" value="{{ $date }}">
            <div class="dt-search">
                <svg class="dt-search-icon" width="16" height="16" fill="none" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m16.5 16.5 3.5 3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <input
                    id="search-input"
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search activities…"
                    autocomplete="off"
                >
            </div>
        </form>

        <button id="open-log-modal" class="btn-primary" type="button" onclick="openLogModal(null)">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            Log Activity
        </button>
    </div>

    {{-- ── Timeline Groups ───────────────────────────────────────── --}}
    @if($activities->isEmpty())
        <div class="dt-card empty-state">
            <svg width="48" height="48" fill="none" viewBox="0 0 24 24" style="color:var(--slate-300)"><rect x="3" y="3" width="18" height="18" rx="3" stroke="currentColor" stroke-width="1.5"/><path d="M8 12h8M8 8h8M8 16h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <p>No activities found matching your search.</p>
        </div>
    @else
        <div style="display:flex; flex-direction:column; gap:.875rem;">
            @foreach($activities as $activity)
                @php
                    $updates = $activity->updates;
                    $hasUpdates = $updates->isNotEmpty();
                    $latestStatus = $updates->first()?->status;
                    $groupBadgeClass = $latestStatus === 'done' ? 'badge-done' : ($latestStatus === 'pending' ? 'badge-pending' : '');
                @endphp
                <div class="activity-group" id="activity-{{ $activity->id }}">
                    {{-- Group Header --}}
                    <div class="activity-group-header">
                        <div style="display:flex; align-items:center; gap:.75rem; flex:1; min-width:0;">
                            <div class="activity-icon">{{ strtoupper(substr($activity->title, 0, 2)) }}</div>
                            <div style="min-width:0;">
                                <h3 style="font-size:.9375rem; font-weight:700; color:var(--slate-900); margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $activity->title }}</h3>
                                @if($activity->description)
                                    <p style="font-size:.8rem; color:var(--slate-400); margin:.15rem 0 0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:320px;">{{ $activity->description }}</p>
                                @endif
                            </div>
                        </div>
                        <div style="display:flex; align-items:center; gap:.625rem; flex-shrink:0;">
                            @if($hasUpdates && $latestStatus)
                                <span class="badge {{ $groupBadgeClass }}">
                                    @if($latestStatus === 'done') ✓ @else ◉ @endif
                                    {{ ucfirst($latestStatus) }}
                                </span>
                            @else
                                <span class="badge" style="background:var(--slate-100); color:var(--slate-400);">— Not Updated</span>
                            @endif
                            <button
                                class="btn-log"
                                type="button"
                                onclick="openLogModal({{ $activity->id }}, '{{ addslashes($activity->title) }}')"
                            >
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
                                Log
                            </button>
                        </div>
                    </div>

                    {{-- Update Timeline Entries --}}
                    @if($hasUpdates)
                        <ul class="timeline-list">
                            @foreach($updates as $update)
                                <li class="timeline-entry" style="animation-delay: {{ $loop->index * 0.04 }}s">
                                    {{-- Avatar --}}
                                    <div class="user-avatar" title="{{ $update->user?->name ?? 'Unknown' }}">
                                        {{ strtoupper(substr($update->user?->name ?? '?', 0, 2)) }}
                                    </div>
                                    {{-- Details --}}
                                    <div style="flex:1; min-width:0;">
                                        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:.5rem;">
                                            <span style="font-size:.875rem; font-weight:600; color:var(--slate-800);">{{ $update->user?->name ?? 'Unknown User' }}</span>
                                            <span class="badge {{ $update->status === 'done' ? 'badge-done' : 'badge-pending' }}">
                                                {{ ucfirst($update->status) }}
                                            </span>
                                            <span style="font-size:.75rem; color:var(--slate-400); margin-left:auto;">{{ $update->created_at->format('H:i') }}</span>
                                        </div>
                                        @if($update->remark)
                                            <p style="font-size:.8125rem; color:var(--slate-500); margin:.3rem 0 0; line-height:1.5;">{{ $update->remark }}</p>
                                        @else
                                            <p style="font-size:.8125rem; color:var(--slate-300); margin:.3rem 0 0; font-style:italic;">No remark</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="no-update-chip">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 8v4M12 16h.01" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            No updates logged for this date yet.
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

</div>{{-- end outer flex --}}

{{-- ══════════════════════════════════════════════════════
     LOG ACTIVITY MODAL
     ══════════════════════════════════════════════════════ --}}
<dialog id="log-modal" aria-labelledby="modal-title" aria-modal="true">
    <div class="modal-header">
        <div>
            <h2 id="modal-title" style="font-size:1.0625rem; font-weight:700; margin:0;">Log Activity</h2>
            <p id="modal-subtitle" style="font-size:.8rem; color:rgba(255,255,255,.6); margin:.25rem 0 0;"></p>
        </div>
        <button class="modal-close" type="button" onclick="closeLogModal()" aria-label="Close">&#10005;</button>
    </div>

    <form id="log-form" action="{{ route('activity-updates.store') }}" method="POST">
        <div class="modal-body">
            @csrf
            <input type="hidden" name="redirect_date" value="{{ $date }}">

            {{-- Activity selector --}}
            <div class="form-group" id="activity-selector-group">
                <label class="form-label" for="modal-activity-id">Activity</label>
                <select id="modal-activity-id" name="activity_id" class="form-control" required>
                    <option value="">Select an activity…</option>
                    @foreach($allActivities as $act)
                        <option value="{{ $act->id }}">{{ $act->title }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Pre-selected activity display (shown when opened from a Log button) --}}
            <div id="selected-activity-display" style="display:none;" class="form-group">
                <label class="form-label">Activity</label>
                <div style="background:var(--indigo-50); border:1.5px solid var(--indigo-100); border-radius:.625rem; padding:.625rem .875rem;">
                    <p id="selected-activity-name" style="font-size:.9375rem; font-weight:700; color:var(--indigo-700); margin:0;"></p>
                </div>
            </div>

            {{-- Status --}}
            <div class="form-group">
                <label class="form-label">Status</label>
                <div class="status-toggle">
                    <input type="radio" name="status" id="modal-status-pending" value="pending" checked>
                    <input type="radio" name="status" id="modal-status-done"    value="done">
                    <label for="modal-status-pending" style="order:1;">⏳ Pending</label>
                    <label for="modal-status-done"    style="order:2;">✓ Done</label>
                </div>
            </div>

            {{-- Remark --}}
            <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" for="modal-remark">Remark <span style="color:var(--slate-400); font-weight:400;">(optional)</span></label>
                <textarea id="modal-remark" name="remark" class="form-control" placeholder="Add a note about this update…" maxlength="1000"></textarea>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-ghost" onclick="closeLogModal()">Cancel</button>
            <button type="submit" class="btn-primary">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Save Log
            </button>
        </div>
    </form>
</dialog>

<script>
    // ── Search auto-submit (debounced 350ms) ──────────────────
    (function () {
        const form  = document.getElementById('search-form');
        const input = document.getElementById('search-input');
        let timer;
        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(function () { form.submit(); }, 350);
        });
    })();

    // ── Modal helpers ─────────────────────────────────────────
    const modal      = document.getElementById('log-modal');
    const actSel     = document.getElementById('activity-selector-group');
    const actDisplay = document.getElementById('selected-activity-display');
    const actName    = document.getElementById('selected-activity-name');
    const actSelect  = document.getElementById('modal-activity-id');
    const subtitle   = document.getElementById('modal-subtitle');

    // ── Status toggle visual state ────────────────────────────
    const labelPending = document.querySelector('label[for="modal-status-pending"]');
    const labelDone    = document.querySelector('label[for="modal-status-done"]');
    const radioPending = document.getElementById('modal-status-pending');
    const radioDone    = document.getElementById('modal-status-done');

    function updateStatusToggle() {
        if (radioPending.checked) {
            labelPending.className = 'active-pending';
            labelDone.className    = '';
        } else {
            labelPending.className = '';
            labelDone.className    = 'active-done';
        }
    }

    radioPending.addEventListener('change', updateStatusToggle);
    radioDone.addEventListener('change', updateStatusToggle);

    function openLogModal(activityId, activityTitle) {
        // Reset form
        document.getElementById('log-form').reset();
        document.getElementById('modal-remark').value = '';
        // Default to "pending"
        radioPending.checked = true;
        updateStatusToggle();

        if (activityId) {
            // Pre-selected: hide dropdown, show name card
            actSel.style.display     = 'none';
            actDisplay.style.display = 'block';
            actName.textContent      = activityTitle;
            actSelect.value          = activityId;
            subtitle.textContent     = 'Logging update for: ' + activityTitle;
        } else {
            // Generic open: show dropdown
            actSel.style.display     = 'block';
            actDisplay.style.display = 'none';
            actSelect.value          = '';
            subtitle.textContent     = 'Select an activity and record its status.';
        }

        modal.showModal();
        // Auto-focus first visible input
        setTimeout(function () {
            if (activityId) {
                document.getElementById('modal-remark').focus();
            } else {
                actSelect.focus();
            }
        }, 80);
    }

    function closeLogModal() {
        modal.close();
    }

    // Close on backdrop click
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeLogModal();
    });

    // Close on Escape
    modal.addEventListener('cancel', function (e) {
        e.preventDefault();
        closeLogModal();
    });

    // Init toggle state
    updateStatusToggle();
</script>
@endsection
