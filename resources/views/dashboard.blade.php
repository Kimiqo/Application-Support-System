@extends('layouts.app')

@section('content')
<div class="grid gap-6 lg:grid-cols-4">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Total Activities</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $totalActivities }}</p>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Activities Updated Today</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $activitiesUpdatedToday }}</p>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Completed Today</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $completedToday }}</p>
    </div>
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <p class="text-sm font-medium text-slate-500">Pending Today</p>
        <p class="mt-4 text-3xl font-semibold text-slate-900">{{ $pendingToday }}</p>
    </div>
</div>
@endsection
