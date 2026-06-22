@extends('layouts.app')

@section('content')
<div class="space-y-8">
    <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Security Settings</h1>
                <p class="mt-1 text-sm text-slate-500">Manage your password, two-factor authentication, and passkeys.</p>
            </div>
        </div>

        @if(session('status'))
            <div class="mt-6 rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-700 ring-1 ring-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                <h2 class="text-lg font-semibold text-slate-900">Update password</h2>
                <form method="POST" action="{{ route('security.update') }}" class="mt-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">New password</label>
                        <input id="password" name="password" type="password" required class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
                        @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 block w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-indigo-500" />
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">Update password</button>
                </form>
            </section>

            @if($canManageTwoFactor)
                <section class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h2 class="text-lg font-semibold text-slate-900">Two-factor authentication</h2>
                    <p class="mt-2 text-sm text-slate-500">Enable or disable two-factor authentication for your account.</p>

                    @if($requiresConfirmation)
                        <p class="mt-4 rounded-2xl bg-amber-50 p-4 text-sm text-amber-700 ring-1 ring-amber-200">A confirmation step is required before changing two-factor authentication settings.</p>
                    @endif

                    <div class="mt-6 space-y-3">
                        <p class="text-sm text-slate-600">Status: <span class="font-semibold text-slate-900">{{ $twoFactorEnabled ? 'Enabled' : 'Disabled' }}</span></p>
                        <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Return to profile settings</a>
                    </div>
                </section>
            @endif
        </div>

        @if($canManagePasskeys)
            <section class="mt-6 rounded-3xl border border-slate-200 bg-white p-6">
                <h2 class="text-lg font-semibold text-slate-900">Passkeys</h2>
                <p class="mt-2 text-sm text-slate-500">Manage your registered passkeys for passwordless authentication.</p>

                @if(count($passkeys))
                    <div class="mt-6 overflow-hidden rounded-3xl border border-slate-200">
                        <dl class="divide-y divide-slate-200 bg-slate-50">
                            @foreach($passkeys as $passkey)
                                <div class="px-6 py-5 sm:grid sm:grid-cols-[1fr_auto] sm:gap-4 sm:px-8">
                                    <div>
                                        <dt class="text-sm font-medium text-slate-900">{{ $passkey['name'] }}</dt>
                                        <dd class="mt-1 text-sm text-slate-600">Added {{ $passkey['created_at_diff'] }} · Last used {{ $passkey['last_used_at_diff'] ?? 'never' }}</dd>
                                    </div>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-6 text-sm text-slate-600">No passkeys are registered.</div>
                @endif
            </section>
        @endif
    </div>
</div>
@endsection
