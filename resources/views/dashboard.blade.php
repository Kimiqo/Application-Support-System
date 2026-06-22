@extends('layouts.app')

@section('content')
<div class="grid gap-6 lg:grid-cols-4">
    <div class="rounded-3xl border border-white/50 bg-white/60 backdrop-blur-xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <div class="flex items-center justify-between">
            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Total Activities</p>
            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-50 text-[#4B48ED] shadow-sm">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
        <p class="mt-4 text-4xl font-extrabold text-slate-900 tracking-tight">{{ $totalActivities }}</p>
    </div>
    
    <div class="rounded-3xl border border-white/50 bg-white/60 backdrop-blur-xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <div class="flex items-center justify-between">
            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Updated Today</p>
            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 shadow-sm">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </div>
        </div>
        <p class="mt-4 text-4xl font-extrabold text-slate-900 tracking-tight">{{ $activitiesUpdatedToday }}</p>
    </div>
    
    <div class="rounded-3xl border border-white/50 bg-white/60 backdrop-blur-xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <div class="flex items-center justify-between">
            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Completed Today</p>
            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 shadow-sm">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>
        <p class="mt-4 text-4xl font-extrabold text-slate-900 tracking-tight">{{ $completedToday }}</p>
    </div>
    
    <div class="rounded-3xl border border-white/50 bg-white/60 backdrop-blur-xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
        <div class="flex items-center justify-between">
            <p class="text-sm font-bold text-slate-500 uppercase tracking-wider">Pending Today</p>
            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 shadow-sm">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="mt-4 text-4xl font-extrabold text-slate-900 tracking-tight">{{ $pendingToday }}</p>
    </div>
</div>
@endsection
