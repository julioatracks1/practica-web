<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">@include("partials.server-badge")
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-10 sm:pt-0 bg-gradient-to-br from-purple-700 via-purple-600 to-purple-900">
            <div class="flex flex-col items-center mb-6">
                <a href="/" class="flex items-center justify-center w-20 h-20 rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 shadow-lg">
                    <x-application-logo class="w-12 h-12 fill-current text-white" />
                </a>
                <span class="mt-3 text-xl font-semibold text-white tracking-wide">{{ config('app.name', 'Laravel') }}</span>
            </div>

            <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-2xl overflow-hidden rounded-2xl border-t-4 border-purple-600">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-purple-100/80">&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}</p>
        </div>
    </body>
</html>
