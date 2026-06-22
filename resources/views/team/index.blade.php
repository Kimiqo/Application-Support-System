@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 to-indigo-700 px-8 py-7">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_85%_0%,rgba(139,92,246,0.4),transparent_65%)]"></div>
        <div class="relative z-10">
            <h1 class="text-2xl font-bold tracking-tight text-white">Team</h1>
            <p class="mt-1 text-sm text-white/60">All registered users and their activity for today.</p>
        </div>
        <div class="relative z-10 mt-6 flex flex-wrap gap-3">
            @foreach([['Members', $totalUsers, 'text-white'], ['Active Today', $activeToday, 'text-emerald-300'], ['Logs Today', $totalToday, 'text-amber-300']] as [$label, $value, $color])
                <div class="min-w-[110px] rounded-xl border border-white/15 bg-white/10 px-5 py-3 text-center backdrop-blur-sm">
                    <p class="text-xs font-semibold uppercase tracking-widest text-white/50">{{ $label }}</p>
                    <p class="mt-1 text-3xl font-bold {{ $color }}">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- User cards --}}
    @if($users->isEmpty())
        <div class="flex flex-col items-center rounded-3xl border border-slate-200 bg-white py-16 text-slate-400 shadow-sm">
            <svg width="48" height="48" fill="none" viewBox="0 0 24 24" class="mb-3 text-slate-300"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.5"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            <p class="text-sm">No team members found.</p>
        </div>
    @else
        <div class="grid gap-4" style="grid-template-columns: repeat(auto-fill, minmax(272px, 1fr));">
            @foreach($users as $user)
                @php
                    $isActive = $user->updates_today > 0;
                    $initials = collect(explode(' ', $user->name))->map(fn($w) => strtoupper($w[0]))->take(2)->join('');
                    $lastUpdate = $user->activityUpdates->first();
                @endphp
                <div class="group flex flex-col overflow-hidden rounded-2xl border border-white/50 bg-white/60 backdrop-blur-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition hover:-translate-y-0.5 hover:shadow-lg">
                    {{-- Top colour band --}}
                    <div class="h-1 {{ $isActive ? 'bg-gradient-to-r from-emerald-500 to-indigo-500' : 'bg-gradient-to-r from-indigo-500 to-violet-500' }}"></div>

                    <div class="flex-1 p-5">
                        {{-- Avatar --}}
                        <div class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-500 text-base font-bold text-white">
                            {{ $initials }}
                        </div>

                        {{-- Status --}}
                        <div class="mb-1 flex items-center gap-2">
                            <span class="inline-block h-2.5 w-2.5 rounded-full {{ $isActive ? 'bg-emerald-500 shadow-[0_0_0_3px_rgba(16,185,129,0.2)]' : 'bg-slate-300' }}"></span>
                            <span class="text-xs font-semibold uppercase tracking-wide {{ $isActive ? 'text-emerald-600' : 'text-slate-400' }}">
                                {{ $isActive ? 'Active today' : 'No activity today' }}
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-slate-900">{{ $user->name }}</h3>
                        <p class="truncate text-sm text-slate-400">{{ $user->email }}</p>

                        {{-- Mini stats --}}
                        <div class="mt-4 flex divide-x divide-white/40 border-t border-white/40 pt-4">
                            <div class="flex-1 text-center">
                                <span class="block text-xl font-bold text-indigo-600">{{ $user->updates_today }}</span>
                                <span class="block text-xs font-semibold uppercase tracking-wide text-slate-400">Today</span>
                            </div>
                            <div class="flex-1 text-center">
                                <span class="block text-xl font-bold text-slate-900">{{ $user->done_today }}</span>
                                <span class="block text-xs font-semibold uppercase tracking-wide text-slate-400">Done</span>
                            </div>
                            <div class="flex-1 text-center">
                                <span class="block text-xl font-bold text-slate-900">{{ $user->total_updates }}</span>
                                <span class="block text-xs font-semibold uppercase tracking-wide text-slate-400">All Time</span>
                            </div>
                        </div>
                    </div>

                    {{-- Last activity footer --}}
                    <div class="flex items-center gap-1.5 truncate border-t border-white/40 bg-white/40 backdrop-blur-md px-5 py-3 text-xs text-slate-500 font-medium">
                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" class="shrink-0"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.5"/><path d="M12 7v5l3 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        @if($lastUpdate)
                            Last: <strong class="font-semibold text-slate-600">{{ $lastUpdate->activity?->title ?? 'Unknown' }}</strong>&nbsp;·&nbsp;{{ $lastUpdate->created_at->diffForHumans() }}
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
