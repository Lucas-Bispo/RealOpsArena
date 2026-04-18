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
        <div class="min-h-screen">
            <livewire:layout.navigation />

            @if (isset($header))
                <header class="border-b border-white/10 bg-slate-950/70 backdrop-blur-xl dark:border-white/10 dark:bg-slate-950/70 light:border-slate-200 light:bg-white/85">
                    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-5 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
