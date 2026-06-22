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
        --violet-500: #8b5cf6;
        --emerald-100:#d1fae5;
        --emerald-500:#10b981;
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

    /* ── Hero ───────────────────────────────────────────── */
    .tm-hero {
        background: linear-gradient(135deg, var(--slate-900) 0%, var(--indigo-700) 100%);
        border-radius: 1.25rem;
        padding: 1.75rem 2rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .tm-hero::before {
        content:'';
        position:absolute;
        inset:0;
        background: radial-gradient(ellipse at 85% 0%, rgba(139,92,246,.4) 0%, transparent 65%);
        pointer-events:none;
    }

    /* ── Stat pills ─────────────────────────────────────── */
    .tm-stat-pill {
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.14);
        border-radius: .75rem;
        padding: .75rem 1.25rem;
        min-width: 110px;
        text-align: center;
        backdrop-filter: blur(8px);
    }

    /* ── User card grid ─────────────────────────────────── */
    .tm-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 1rem;
    }

    /* ── User card ──────────────────────────────────────── */
    .tm-card {
        background: #fff;
        border: 1px solid var(--slate-200);
        border-radius: 1.125rem;
        overflow: hidden;
        transition: box-shadow .2s, transform .2s;
        display: flex;
        flex-direction: column;
    }
    .tm-card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,.09);
        transform: translateY(-2px);
    }

    /* Card top band */
    .tm-card-band {
        height: 4px;
        background: linear-gradient(90deg, var(--indigo-500), var(--violet-500));
    }
    .tm-card-band.active {
        background: linear-gradient(90deg, var(--emerald-500), var(--indigo-500));
    }

    .tm-card-body { padding: 1.25rem; flex: 1; }

    /* Avatar */
    .tm-avatar {
        width: 3rem;
        height: 3rem;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--indigo-500), var(--violet-500));
        color: #fff;
        font-size: .9375rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-bottom: .875rem;
    }

    /* Status dot */
    .status-dot {
        width: .625rem;
        height: .625rem;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }
    .status-dot.active   { background: var(--emerald-500); box-shadow: 0 0 0 3px rgba(16,185,129,.2); }
    .status-dot.inactive { background: var(--slate-300); }

    /* Mini stats row */
    .tm-mini-stats {
        display: flex;
        gap: .75rem;
        margin-top: .875rem;
        padding-top: .875rem;
        border-top: 1px solid var(--slate-100);
    }
    .tm-mini-stat {
        flex: 1;
        text-align: center;
    }
    .tm-mini-stat-val {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--slate-900);
        display: block;
        line-height: 1.2;
    }
    .tm-mini-stat-val.accent { color: var(--indigo-600); }
    .tm-mini-stat-label {
        font-size: .7rem;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--slate-400);
        display: block;
        margin-top: .2rem;
    }

    /* Last activity */
    .tm-last {
        padding: .75rem 1.25rem;
        background: var(--slate-50);
        border-top: 1px solid var(--slate-100);
        font-size: .75rem;
        color: var(--slate-400);
        display: flex;
        align-items: center;
        gap: .375rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tm-last strong { color: var(--slate-600); font-weight: 600; }

    /* Empty state */
    .tm-empty {
        text-align: center;
        padding: 4rem 1rem;
        color: var(--slate-400);
    }
</style>

<div style="display:flex; flex-direction:column; gap:1.25rem;">

    {{-- Hero --}}
    <div class="tm-hero">
        <div style="position:relative; z-index:1;">
            <div style="display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:1.25rem;">
                <div>
                    <h1 style="font-size:1.5rem; font-weight:700; letter-spacing:-.02em; margin:0 0 .375rem;">Team</h1>
                    <p style="font-size:.875rem; color:rgba(255,255,255,.6); margin:0;">All registered users and their activity for today.</p>
                </div>
            </div>
            <div style="display:flex; gap:.75rem; margin-top:1.25rem; flex-wrap:wrap;">
                <div class="tm-stat-pill">
                    <p style="font-size:.7rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.5); margin:0 0 .375rem;">Members</p>
                    <p style="font-size:1.75rem; font-weight:700; margin:0;">{{ $totalUsers }}</p>
                </div>
                <div class="tm-stat-pill">
                    <p style="font-size:.7rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.5); margin:0 0 .375rem;">Active Today</p>
                    <p style="font-size:1.75rem; font-weight:700; margin:0; color:#6ee7b7;">{{ $activeToday }}</p>
                </div>
                <div class="tm-stat-pill">
                    <p style="font-size:.7rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.5); margin:0 0 .375rem;">Logs Today</p>
                    <p style="font-size:1.75rem; font-weight:700; margin:0; color:#fcd34d;">{{ $totalToday }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- User cards --}}
    @if($users->isEmpty())
        <div class="tm-empty">
            <svg width="48" height="48" fill="none" viewBox="0 0 24 24" style="margin:0 auto 1rem; color:var(--slate-300)"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <p>No team members found.</p>
        </div>
    @else
        <div class="tm-grid">
            @foreach($users as $user)
                @php
                    $isActive   = $user->updates_today > 0;
                    $initials   = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join('');
                    $lastUpdate = $user->activityUpdates->first();
                @endphp
                <div class="tm-card">
                    <div class="tm-card-band {{ $isActive ? 'active' : '' }}"></div>
                    <div class="tm-card-body">
                        <div class="tm-avatar">{{ $initials }}</div>

                        <div style="display:flex; align-items:center; gap:.5rem; margin-bottom:.25rem;">
                            <span class="status-dot {{ $isActive ? 'active' : 'inactive' }}"></span>
                            <span style="font-size:.7rem; font-weight:600; letter-spacing:.06em; text-transform:uppercase; color:{{ $isActive ? 'var(--emerald-600)' : 'var(--slate-400)' }};">
                                {{ $isActive ? 'Active today' : 'No activity today' }}
                            </span>
                        </div>

                        <h3 style="font-size:1rem; font-weight:700; color:var(--slate-900); margin:.25rem 0 .125rem;">{{ $user->name }}</h3>
                        <p style="font-size:.8125rem; color:var(--slate-400); margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $user->email }}</p>

                        <div class="tm-mini-stats">
                            <div class="tm-mini-stat">
                                <span class="tm-mini-stat-val accent">{{ $user->updates_today }}</span>
                                <span class="tm-mini-stat-label">Today</span>
                            </div>
                            <div class="tm-mini-stat" style="border-left:1px solid var(--slate-100);">
                                <span class="tm-mini-stat-val">{{ $user->done_today }}</span>
                                <span class="tm-mini-stat-label">Done</span>
                            </div>
                            <div class="tm-mini-stat" style="border-left:1px solid var(--slate-100);">
                                <span class="tm-mini-stat-val">{{ $user->total_updates }}</span>
                                <span class="tm-mini-stat-label">All Time</span>
                            </div>
                        </div>
                    </div>

                    {{-- Last activity footer --}}
                    <div class="tm-last">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" style="flex-shrink:0;"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        @if($lastUpdate)
                            Last: <strong>{{ $lastUpdate->activity?->title ?? 'Unknown' }}</strong>&nbsp;·&nbsp;{{ $lastUpdate->created_at->diffForHumans() }}
                        @else
                            No updates logged yet
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
