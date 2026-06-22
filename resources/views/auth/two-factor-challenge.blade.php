@extends('layouts.guest')

@section('content')
<form method="POST" action="{{ route('two-factor.login') }}" class="space-y-6">
    @csrf

    <div>
        <label for="code" class="block text-sm font-medium text-slate-700">Authentication code</label>
        <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" required class="mt-1 block w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
    </div>

    <div>
        <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Verify</button>
    </div>
</form>
@endsection
