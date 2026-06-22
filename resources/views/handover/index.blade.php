@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Daily Handover</h1>
                <p class="mt-1 text-sm text-slate-600">View activity updates for a selected date, newest first.</p>
            </div>
            <form action="{{ route('handover.index') }}" method="GET" class="flex items-center gap-3">
                <label for="date" class="text-sm font-medium text-slate-700">Date</label>
                <input id="date" name="date" type="date" value="{{ $date }}" class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-blue-500">
                <button type="submit" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Filter</button>
            </form>
        </div>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Staff Member</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Remark</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-slate-500">Updated At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse($updates as $update)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">{{ $update->activity->title }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-700">{{ $update->user->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold {{ $update->status === 'done' ? 'text-green-700' : 'text-orange-700' }}">{{ ucfirst($update->status) }}</td>
                            <td class="px-6 py-4 whitespace-normal text-sm text-slate-600">{{ $update->remark }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">{{ $update->created_at->format('M j, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-sm text-slate-500">No updates found for this date.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $updates->links() }}
        </div>
    </div>
</div>
@endsection
