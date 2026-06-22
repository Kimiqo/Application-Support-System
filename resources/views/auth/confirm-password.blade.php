@extends('layouts.guest')

@section('content')
<form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
    @csrf

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
    </div>

    <div>
        <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Confirm Password</button>
    </div>
</form>
@endsection
