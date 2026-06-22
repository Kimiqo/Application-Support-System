<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Task Tracker') }}</title>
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
    <body class="min-h-screen bg-gradient-to-br from-indigo-50 via-slate-50 to-purple-50 text-slate-900">
        <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]" style="align-items:start;">
            <aside class="hidden border-r border-white/40 bg-white/40 backdrop-blur-xl text-slate-900 lg:block shadow-[4px_0_24px_-12px_rgba(0,0,0,0.1)] z-10" style="position:sticky; top:0; height:100vh; overflow-y:auto;">
                <div class="flex h-full flex-col justify-between px-4 py-6">
                    <div class="space-y-8">
                        <div class="flex items-center gap-3 px-2">
                            <img src="{{ asset('images/task_tracker_logo.png') }}" alt="Logo" class="h-10 w-auto object-contain mix-blend-multiply">
                            <div>
                                <p class="text-base font-bold text-slate-900 tracking-tight">{{ config('app.name', 'Task Tracker') }}</p>
                                <p class="text-xs text-slate-500 font-medium">Support operations</p>
                            </div>
                        </div>

                        <nav class="space-y-1 px-2">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all {{ request()->routeIs('dashboard') ? 'bg-[#4B48ED] text-white shadow-md shadow-[#4B48ED]/20' : 'text-slate-600 hover:bg-white/60 hover:text-[#4B48ED]' }}">
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('daily-tracker.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all {{ request()->routeIs('daily-tracker.*') ? 'bg-[#4B48ED] text-white shadow-md shadow-[#4B48ED]/20' : 'text-slate-600 hover:bg-white/60 hover:text-[#4B48ED]' }}">
                                <span>Daily Tracker</span>
                            </a>
                            <a href="{{ route('activities.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all {{ request()->routeIs('activities.*') ? 'bg-[#4B48ED] text-white shadow-md shadow-[#4B48ED]/20' : 'text-slate-600 hover:bg-white/60 hover:text-[#4B48ED]' }}">
                                <span>Activities</span>
                            </a>
                            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all {{ request()->routeIs('reports.*') ? 'bg-[#4B48ED] text-white shadow-md shadow-[#4B48ED]/20' : 'text-slate-600 hover:bg-white/60 hover:text-[#4B48ED]' }}">
                                <span>Reports</span>
                            </a>
                            <a href="{{ route('team.index') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all {{ request()->routeIs('team.*') ? 'bg-[#4B48ED] text-white shadow-md shadow-[#4B48ED]/20' : 'text-slate-600 hover:bg-white/60 hover:text-[#4B48ED]' }}">
                                <span>Team</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all {{ request()->routeIs('profile.*') || request()->routeIs('security.*') || request()->routeIs('appearance.*') ? 'bg-[#4B48ED] text-white shadow-md shadow-[#4B48ED]/20' : 'text-slate-600 hover:bg-white/60 hover:text-[#4B48ED]' }}">
                                <span>Settings</span>
                            </a>
                        </nav>
                    </div>

                    <div class="rounded-2xl border border-white/50 bg-white/50 backdrop-blur-md p-4 text-sm shadow-sm">
                        @auth
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Signed in as</p>
                            <p class="mt-2 text-sm font-bold text-slate-900">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 font-medium">{{ auth()->user()->email }}</p>
                            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                                @csrf
                                <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-white px-3 py-2 text-xs font-bold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:text-[#4B48ED] border border-slate-200">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-xl bg-[#4B48ED] px-3 py-2 text-sm font-bold text-white shadow-md shadow-[#4B48ED]/20 transition hover:bg-indigo-700">Login</a>
                        @endauth
                    </div>
                </div>
            </aside>

            <div class="flex min-h-screen flex-col">
                <header class="sticky top-0 z-10 border-b border-white/40 bg-white/40 backdrop-blur-xl shadow-sm lg:hidden">
                    <div class="px-4 py-4 sm:px-6">
                        <details class="group">
                            <summary class="flex w-full cursor-pointer items-center justify-between rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-900 transition hover:border-slate-300">
                                <span class="flex items-center gap-3">
                                    <img src="{{ asset('images/task_tracker_logo.png') }}" alt="Logo" class="h-8 w-auto object-contain mix-blend-multiply">
                                    <span>{{ config('app.name', 'Task Tracker') }}</span>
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

                <main class="flex-1 bg-transparent px-4 py-8 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        @yield('content')
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
