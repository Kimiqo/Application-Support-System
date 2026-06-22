@extends('layouts.guest')

@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-6">
    @csrf

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 block w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-1 block w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
    </div>

    <div class="flex items-center justify-between text-sm text-slate-600">
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:text-indigo-700">Forgot your password?</a>
        @endif
    </div>

    <div>
        <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Login</button>
    </div>

    <p class="mt-6 text-center text-sm text-slate-500">Don't have an account? <a href="{{ route('register') }}" class="font-medium text-indigo-600 hover:text-indigo-700">Register</a></p>
</form>
@endsection
