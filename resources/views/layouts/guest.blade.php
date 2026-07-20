<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'RentFlow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="h-full font-sans text-ink antialiased">
        <div class="relative flex min-h-full flex-col items-center justify-center overflow-hidden bg-surface px-4 py-10 sm:px-6">
            {{-- Decorative background --}}
            <div class="pointer-events-none absolute inset-0 -z-10">
                <div class="absolute inset-0 bg-dot-grid opacity-60 [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]"></div>
                <div class="absolute -top-32 left-1/2 h-[32rem] w-[32rem] -translate-x-1/2 rounded-full bg-primary-500/10 blur-3xl"></div>
                <div class="absolute bottom-0 right-0 h-96 w-96 translate-x-1/3 translate-y-1/3 rounded-full bg-indigo-400/10 blur-3xl"></div>
            </div>

            <main class="w-full max-w-md animate-fade-in-up">
                {{ $slot }}
            </main>

            <p class="mt-8 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} RentFlow. Crafted for modern landlords.
            </p>
        </div>
    </body>
</html>
