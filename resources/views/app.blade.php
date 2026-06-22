<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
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
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="min-h-screen flex items-center justify-center px-4 py-12">
            <div class="max-w-3xl rounded-3xl bg-white p-10 shadow-xl">
                <h1 class="text-2xl font-semibold text-slate-900">Legacy app root</h1>
                <p class="mt-4 text-slate-600">This view is retained for compatibility. The application now uses Blade layouts under <code>resources/views/layouts</code>.</p>
            </div>
        </div>
    </body>
</html>
