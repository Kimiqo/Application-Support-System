@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 to-indigo-700 px-8 py-7">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_90%_0%,rgba(139,92,246,0.4),transparent_60%)]"></div>
        <div class="relative z-10">
            <h1 class="text-2xl font-bold tracking-tight text-white">Reports</h1>
            <p class="mt-1 text-sm text-white/60">Audit activity updates over any custom date range.</p>
        </div>
    </div>

    {{-- Filter + Results card --}}
    <div class="overflow-hidden rounded-3xl border border-white/50 bg-white/60 backdrop-blur-xl shadow-[0_8px_30px_rgb(0,0,0,0.04)]">

        {{-- Date filter form --}}
        <form action="{{ route('reports.index') }}" method="GET"
              class="flex flex-wrap items-end gap-4 border-b border-white/40 bg-white/40 backdrop-blur-md px-6 py-5">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500" for="rpt-start">Start Date</label>
                <input
                    class="rounded-xl border border-slate-200 bg-white/80 backdrop-blur-sm px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    type="date" id="rpt-start" name="start" value="{{ $start ?? '' }}" required>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wide text-slate-500" for="rpt-end">End Date</label>
                <input
                    class="rounded-xl border border-slate-200 bg-white/80 backdrop-blur-sm px-3.5 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                    type="date" id="rpt-end" name="end" value="{{ $end ?? '' }}" required>
            </div>
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 active:scale-95">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="m16.5 16.5 3.5 3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Run Report
            </button>
        </form>

        {{-- Results --}}
        @if(isset($results))
            @if($results->isNotEmpty())

                {{-- Results bar --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/40 bg-white/40 backdrop-blur-md px-6 py-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                        {{ $results->total() }} result{{ $results->total() !== 1 ? 's' : '' }} found
                    </p>
                    @if($start && $end)
                        <div class="flex items-center gap-2 text-xs text-slate-400">
                            Showing
                            <span class="rounded-md bg-indigo-50 px-2 py-0.5 font-semibold text-indigo-600">
                                {{ \Illuminate\Support\Carbon::parse($start)->format('M j, Y') }}
                            </span>
                            to
                            <span class="rounded-md bg-indigo-50 px-2 py-0.5 font-semibold text-indigo-600">
                                {{ \Illuminate\Support\Carbon::parse($end)->format('M j, Y') }}
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-white/40 text-sm">
                        <thead class="bg-[#4B48ED] text-white">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Date / Time</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Activity</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Status</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Remark</th>
                                <th class="px-5 py-4 text-left text-xs font-bold uppercase tracking-widest">Updated By</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/40 bg-transparent">
                            @foreach($results as $row)
                                <tr class="transition hover:bg-white/50">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="text-sm font-semibold text-slate-700">{{ $row->created_at->format('M j, Y') }}</p>
                                        <p class="text-xs text-slate-400">{{ $row->created_at->format('H:i') }}</p>
                                    </td>
                                    <td class="max-w-[200px] overflow-hidden text-ellipsis whitespace-nowrap px-5 py-4 font-semibold text-slate-900">
                                        {{ $row->activity->title ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if($row->status === 'done')
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide text-emerald-700">✓ Done</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wide text-amber-700">⏳ Pending</span>
                                        @endif
                                    </td>
                                    <td class="max-w-[260px] overflow-hidden text-ellipsis whitespace-nowrap px-5 py-4 text-slate-500">
                                        {{ $row->remark ?? '—' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <div class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-violet-500 text-xs font-bold text-white">
                                                {{ strtoupper(substr($row->user?->name ?? '?', 0, 2)) }}
                                            </div>
                                            <span class="text-sm font-medium text-slate-700">{{ $row->user?->name ?? 'Unknown' }}</span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $results->appends(request()->query())->links() }}
                </div>

            @else
                <div class="flex flex-col items-center py-16 text-slate-400">
                    <svg width="48" height="48" fill="none" viewBox="0 0 24 24" class="mb-3 text-slate-300"><path d="M9 17H7A5 5 0 0 1 7 7h2M15 7h2a5 5 0 0 1 0 10h-2M8 12h8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                    <p class="text-sm">No activity updates found for the selected date range.</p>
                </div>
            @endif
        @else
            <div class="flex flex-col items-center py-16 text-slate-300">
                <svg width="48" height="48" fill="none" viewBox="0 0 24 24" class="mb-3"><rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="1.5"/><path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                <p class="text-sm text-slate-400">Select a date range above and run the report.</p>
            </div>
        @endif
    </div>

</div>
@endsection
