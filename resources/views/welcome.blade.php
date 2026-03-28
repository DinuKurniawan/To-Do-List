<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'To Do List Plus') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-slate-100">
        <div class="min-h-screen">
            <header class="sticky top-0 z-40 border-b border-white/40 bg-white/70 backdrop-blur-xl dark:border-slate-700/60 dark:bg-slate-900/70">
                <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                    <a href="/" class="inline-flex items-center gap-2">
                        <x-application-logo class="h-8 w-auto fill-current text-indigo-600" />
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-100">To Do Plus</span>
                    </a>

                    <div class="flex items-center gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="ui-btn inline-flex items-center bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2 text-white">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="ui-btn inline-flex items-center rounded-xl border border-slate-300 bg-white/80 px-4 py-2 text-slate-700 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-200">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="ui-btn inline-flex items-center bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2 text-white">
                                Register
                            </a>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 pb-12 pt-10 sm:px-6 lg:px-8 relative z-10">
                <section class="ui-card bg-white/95 px-6 py-10 text-slate-900 sm:px-10 dark:bg-slate-900/80 dark:text-slate-100">
                    <div class="grid items-center gap-10 lg:grid-cols-2">
                        <div>
                            <p class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-800 dark:bg-indigo-500/20 dark:text-indigo-200">
                                Main Page
                            </p>
                            <h1 class="mt-4 text-3xl font-bold leading-tight text-slate-950 dark:text-white sm:text-4xl">
                                Kelola Tugas Harian Lebih Cepat dengan <span class="text-indigo-600 dark:text-indigo-300">To Do List Plus</span>
                            </h1>
                            <p class="mt-4 text-base text-slate-700 dark:text-slate-300">
                                Satu dashboard modern untuk catat tugas, atur deadline, kelola prioritas, cek progress, dan tetap produktif setiap hari.
                            </p>

                            <div class="mt-6 flex flex-wrap gap-3">
                                @auth
                                    <a href="{{ route('dashboard') }}" class="ui-btn inline-flex items-center bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-white">
                                        Buka Dashboard
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="ui-btn inline-flex items-center bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-white">
                                        Mulai Gratis
                                    </a>
                                    <a href="{{ route('login') }}" class="ui-btn inline-flex items-center rounded-xl border border-slate-300 bg-white/80 px-5 py-3 text-slate-700 dark:border-slate-700 dark:bg-slate-800/80 dark:text-slate-200">
                                        Saya Sudah Punya Akun
                                    </a>
                                @endauth
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <article class="ui-card-soft bg-white/90 p-4 dark:bg-slate-800/80">
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Task Management</p>
                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">Tambah, edit, hapus, dan atur prioritas tugas.</p>
                            </article>
                            <article class="ui-card-soft bg-white/90 p-4 dark:bg-slate-800/80">
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Deadline Tracking</p>
                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">Pantau tenggat waktu dan indikator terlambat.</p>
                            </article>
                            <article class="ui-card-soft bg-white/90 p-4 dark:bg-slate-800/80">
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Analytics Dashboard</p>
                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">Lihat progres penyelesaian tugas Anda.</p>
                            </article>
                            <article class="ui-card-soft bg-white/90 p-4 dark:bg-slate-800/80">
                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Dark UI Theme</p>
                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">Tampilan gelap permanen yang nyaman untuk penggunaan lama.</p>
                            </article>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
