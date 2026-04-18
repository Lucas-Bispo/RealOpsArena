<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'OpsArena') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600;instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <script>
            (() => {
                const savedTheme = localStorage.getItem('opsarena-theme');
                const prefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;
                const theme = savedTheme ?? (prefersLight ? 'light' : 'dark');

                document.documentElement.classList.toggle('dark', theme === 'dark');
                document.documentElement.classList.toggle('light', theme === 'light');
                document.body?.classList.toggle('light', theme === 'light');
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(87,214,255,0.16),_transparent_26%),radial-gradient(circle_at_bottom_left,_rgba(251,191,36,0.10),_transparent_24%)]"></div>
            <div class="absolute inset-x-0 top-10 mx-auto h-40 w-40 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <div class="relative w-full max-w-md rounded-3xl border border-white/10 bg-slate-950/80 p-8 shadow-2xl shadow-cyan-950/30 backdrop-blur-xl light:border-slate-200 light:bg-white/90">
                <div class="mb-8 flex flex-col items-center gap-4 text-center">
                    <a href="/" wire:navigate class="flex items-center gap-3 text-slate-100 light:text-slate-900">
                        <x-application-logo class="h-12 w-12 fill-current text-cyan-300 light:text-cyan-600" />
                        <div>
                            <div class="font-semibold tracking-[0.25em] text-cyan-300 uppercase light:text-cyan-700">OpsArena</div>
                            <div class="text-sm text-slate-400 light:text-slate-600">Simulador AWS para SysOps, DevOps e DataOps</div>
                        </div>
                    </a>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
