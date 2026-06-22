@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Appearance</h1>
                <p class="mt-1 text-sm text-slate-500">Choose your preferred theme for the dashboard.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('appearance.update') }}" class="mt-6 space-y-6">
            @csrf

            <div class="grid gap-4 sm:grid-cols-3">
                @foreach(['system' => 'System', 'light' => 'Light', 'dark' => 'Dark'] as $value => $label)
                    <label class="flex cursor-pointer items-center rounded-3xl border border-slate-200 bg-slate-50 p-4 transition hover:border-indigo-400">
                        <input type="radio" name="appearance" value="{{ $value }}" class="h-4 w-4 text-indigo-600" {{ $currentAppearance === $value ? 'checked' : '' }}>
                        <span class="ml-3 text-sm font-medium text-slate-900">{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">Save preference</button>
                <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Back to profile</a>
            </div>
        </form>
    </div>
</div>
@endsection
