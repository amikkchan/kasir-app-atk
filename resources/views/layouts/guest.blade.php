<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-100 antialiased min-h-screen relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(56,189,248,0.18),transparent_26%),radial-gradient(circle_at_80%_0%,rgba(129,140,248,0.12),transparent_22%),radial-gradient(circle_at_50%_80%,rgba(99,102,241,0.1),transparent_32%)]"></div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative px-4">
            <div class="mb-4">
                <a href="/" class="glass-panel px-4 py-3 flex items-center gap-2">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-sky-500 to-indigo-500 flex items-center justify-center text-white font-semibold">
                        K
                    </div>
                    <div>
                        <p class="card-title">Kasir App</p>
                        <p class="text-lg font-semibold text-white">Masuk & Daftar</p>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md glass-panel mt-3 px-6 py-6 border border-white/10 shadow-2xl shadow-sky-900/30">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
