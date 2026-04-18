<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>OpsArena</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600;instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans">
        <div class="relative min-h-screen overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(87,214,255,0.18),_transparent_24%),radial-gradient(circle_at_bottom_right,_rgba(74,222,128,0.14),_transparent_26%)]"></div>
            <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col justify-center px-6 py-16 lg:px-8">
                <div class="max-w-3xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.45em] text-cyan-300">OpsArena</p>
                    <h1 class="mt-6 text-5xl font-semibold tracking-tight text-white sm:text-6xl">
                        Simulador realista de central de chamados para operações AWS.
                    </h1>
                    <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                        Treine cenários práticos de SysOps, DevOps e DataOps com tickets gerados aleatoriamente, progressão de dificuldade e foco em incidentes de produção em nuvem.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="{{ route('login') }}" class="rounded-full bg-cyan-400 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-cyan-300">
                            Entrar
                        </a>
                        <a href="{{ route('register') }}" class="rounded-full border border-white/15 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Criar conta
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
