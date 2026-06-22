@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Record Activity Update</h1>
        <p class="mt-1 text-sm text-slate-600">Capture status, remark, and the support staff member automatically.</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form action="{{ route('activity-updates.store') }}" method="POST">
            @csrf

            @if(isset($selectedActivity))
            <div class="mb-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-700">Selected activity</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $selectedActivity->title }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ $selectedActivity->description ?? 'No description provided.' }}</p>
                <input type="hidden" name="activity_id" value="{{ $selectedActivity->id }}">
            </div>
    @else
            <div class="mb-4">
                <label for="activity_id" class="block text-sm font-medium text-slate-700">Activity</label>
                <select id="activity_id" name="activity_id" class="mt-1 block w-full rounded-md border-gray-300 bg-white py-2 px-3 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-blue-500 sm:text-sm" required>
                    <option value="">Select an activity</option>
                    @foreach($activities as $activity)
                        <option value="{{ $activity->id }}" {{ old('activity_id') == $activity->id ? 'selected' : '' }}>
                            {{ $activity->title }}
                        </option>
                    @endforeach
                </select>
                @error('activity_id')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
    @endif

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700">Status</label>
                <div class="mt-2 flex gap-4">
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="status" value="pending" {{ old('status', 'pending') === 'pending' ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300">
                        <span class="text-sm text-slate-700">Pending</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                        <input type="radio" name="status" value="done" {{ old('status') === 'done' ? 'checked' : '' }} class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300">
                        <span class="text-sm text-slate-700">Done</span>
                    </label>
                </div>
                @error('status')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="remark" class="block text-sm font-medium text-slate-700">Remark</label>
                <textarea id="remark" name="remark" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('remark') }}</textarea>
                @error('remark')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 rounded-lg bg-slate-50 p-4 text-sm text-slate-700">
                Logged in as <strong>{{ auth()->user()->name }}</strong>. Timestamp is recorded automatically.
            </div>

            <div class="flex items-center justify-between gap-3">
                <a href="{{ route('activities.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back to Activities</a>
                <button type="submit" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Save Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
