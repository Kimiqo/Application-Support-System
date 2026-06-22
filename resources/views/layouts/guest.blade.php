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
<body class="min-h-screen bg-white text-slate-900 font-sans antialiased">
    <div class="flex min-h-screen w-full">
        <!-- Left Side: Form -->
        <div class="flex w-full flex-col justify-center px-6 py-12 lg:w-1/2 lg:px-16 xl:px-24">
            <div class="mx-auto w-full max-w-sm">
                <!-- Logo -->
                <div class="mb-10 text-center flex flex-col items-center">
                    <img src="{{ asset('images/task_tracker_logo.png') }}" alt="Logo" class="h-16 w-auto mb-6 object-contain mix-blend-multiply">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">@yield('title', 'Welcome Back !')</h1>
                    <p class="mt-2 text-sm text-slate-400">@yield('subtitle', 'Please enter your details')</p>
                </div>

                @yield('content')

            </div>
        </div>

        <!-- Right Side: Illustration -->
        <div class="hidden lg:flex lg:w-1/2 lg:flex-col lg:items-center lg:justify-center lg:bg-[#5B55FA] p-8 relative overflow-hidden">
            <!-- Glassmorphism Container -->
            <div class="relative z-10 flex w-full max-w-lg flex-col items-center justify-center rounded-[2.5rem] border border-white/20 bg-white/10 p-10 shadow-2xl backdrop-blur-md">
                
                <!-- Illustration Image -->
                <div class="w-full relative mb-8 rounded-2xl overflow-hidden flex justify-center items-center">
                    <img src="{{ asset('images/login_illustration.png') }}" alt="Workspace Illustration" class="w-full max-w-[320px] object-contain rounded-2xl" style="mix-blend-mode: normal;">
                </div>
                
                <!-- Text -->
                <div class="text-center text-white mt-2 w-full">
                    <h2 class="text-2xl font-bold tracking-tight mb-3">Seamless work experience</h2>
                    <p class="text-sm text-indigo-100/80 font-light px-4">Everything you need in an easily customizable dashboard</p>
                </div>

                <!-- Slider Indicators -->
                <div class="mt-10 flex justify-center space-x-2">
                    <div class="h-2 w-8 rounded-full bg-white"></div>
                    <div class="h-2 w-2 rounded-full bg-white/40"></div>
                    <div class="h-2 w-2 rounded-full bg-white/40"></div>
                </div>
            </div>
            
            <!-- Background Decorative Elements -->
            <div class="absolute inset-0 z-0 pointer-events-none opacity-50">
                <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-white/10 blur-[80px]"></div>
                <div class="absolute bottom-1/4 -left-24 h-64 w-64 rounded-full bg-indigo-400/30 blur-[60px]"></div>
            </div>
        </div>
    </div>
</body>
</html>
