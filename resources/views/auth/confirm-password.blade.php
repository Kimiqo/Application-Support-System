@extends('layouts.guest')

@section('title', 'Confirm Password')
@section('subtitle', 'This is a secure area of the application. Please confirm your password before continuing.')

@section('content')
<form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
    @csrf

    <div>
        <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
        <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-2 block w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:border-[#4B48ED] focus:outline-none focus:ring-1 focus:ring-[#4B48ED] transition-colors" />
        @error('password')
            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-4">
        <button type="submit" class="group relative flex w-full justify-center items-center rounded-lg bg-[#4B48ED] px-4 py-3.5 text-sm font-medium text-white shadow-md transition-all hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-[#4B48ED] focus:ring-offset-2">
            Confirm
            <svg class="ml-2 h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </button>
    </div>
</form>
@endsection
