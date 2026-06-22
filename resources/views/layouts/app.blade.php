<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Activity Tracker') }}</title>
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.classList.add('dark');
                }
            })();
        </script>
        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900">
        <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]" style="align-items:start;">
            <aside class="hidden border-r border-slate-200 bg-slate-950 text-slate-100 lg:block" style="position:sticky; top:0; height:100vh; overflow-y:auto;">
                <div class="flex h-full flex-col justify-between px-4 py-6">
                    <div class="space-y-8">
                        <div class="flex items-center gap-3 px-2">
                            <div class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-500 text-lg font-bold text-white">AT</div>
                            <div>
                                <p class="text-base font-semibold tracking-tight">Activity Tracker</p>
                                <p class="text-xs text-slate-400">Support operations</p>
                            </div>
                        </div>

                        <nav class="space-y-1 px-2">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : '' }}">
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('daily-tracker.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('daily-tracker.*') ? 'bg-slate-800 text-white' : '' }}">
                                <span>Daily Tracker</span>
                            </a>
                            <a href="{{ route('activities.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('activities.*') ? 'bg-slate-800 text-white' : '' }}">
                                <span>Activities</span>
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('reports.*') ? 'bg-slate-800 text-white' : '' }}">
                                <span>Reports</span>
                            </a>
                            <a href="{{ route('team.index') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('team.*') ? 'bg-slate-800 text-white' : '' }}">
                                <span>Team</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-800 hover:text-white {{ request()->routeIs('profile.*') || request()->routeIs('security.*') || request()->routeIs('appearance.*') ? 'bg-slate-800 text-white' : '' }}">
                                <span>Settings</span>
                            </a>
                        </nav>
                    </div>

                    <div class="rounded-3xl border border-slate-800 bg-slate-950/70 p-4 text-sm text-slate-300 shadow-xl shadow-slate-950/10">
                        @auth
                            <p class="text-xs uppercase tracking-[0.22em] text-slate-500">Signed in as</p>
                            <p class="mt-3 text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-slate-500">{{ auth()->user()->email }}</p>
                            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                                @csrf
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-950 transition hover:bg-white">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-950 transition hover:bg-white">Login</a>
                        @endauth
                    </div>
                </div>
            </aside>

            <div class="flex min-h-screen flex-col">
                <header class="border-b border-slate-200 bg-white/95 shadow-sm lg:hidden">
                    <div class="px-4 py-4 sm:px-6">
                        <details class="group">
                            <summary class="flex w-full cursor-pointer items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-900 transition hover:border-slate-300">
                                <span class="flex items-center gap-3">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-500 text-lg font-bold text-white">AT</span>
                                    <span>Activity Tracker</span>
                                </span>
                                <span class="text-slate-500 transition group-open:rotate-180">▾</span>
                            </summary>
                            <div class="mt-3 space-y-2 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                                <a href="{{ route('dashboard') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 {{ request()->routeIs('dashboard') ? 'bg-slate-100 text-slate-900' : '' }}">Dashboard</a>
                                <a href="{{ route('daily-tracker.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 {{ request()->routeIs('daily-tracker.*') ? 'bg-slate-100 text-slate-900' : '' }}">Daily Tracker</a>
                                <a href="{{ route('activities.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 {{ request()->routeIs('activities.*') ? 'bg-slate-100 text-slate-900' : '' }}">Activities</a>
                                <a href="{{ route('reports.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 {{ request()->routeIs('reports.*') ? 'bg-slate-100 text-slate-900' : '' }}">Reports</a>
                                <a href="{{ route('team.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 {{ request()->routeIs('team.*') ? 'bg-slate-100 text-slate-900' : '' }}">Team</a>
                                <a href="{{ route('profile.edit') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100 {{ request()->routeIs('profile.*') || request()->routeIs('security.*') || request()->routeIs('appearance.*') ? 'bg-slate-100 text-slate-900' : '' }}">Settings</a>
                                <a href="{{ route('activities.create') }}" class="block rounded-2xl bg-slate-100 px-4 py-3 text-sm font-medium text-slate-900 hover:bg-slate-200">New Activity</a>
                            </div>
                        </details>
                    </div>
                </header>

                <main class="bg-slate-100 px-4 py-8 sm:px-6 lg:px-8">
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
