<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased min-h-screen text-slate-100 relative">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_25%_20%,rgba(56,189,248,0.15),transparent_26%),radial-gradient(circle_at_85%_10%,rgba(129,140,248,0.16),transparent_24%),radial-gradient(circle_at_50%_80%,rgba(99,102,241,0.08),transparent_30%)]"></div>
        <div class="relative min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    <div class="glass-panel px-6 py-4">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
