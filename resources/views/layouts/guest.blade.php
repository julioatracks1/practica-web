<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">@include("partials.server-badge")
        <div class="min-h-screen flex flex-col justify-center items-center py-12 bg-gray-50 px-4">
            <a href="/" class="flex items-center gap-2 mb-6">
                <span class="flex items-center justify-center w-11 h-11 rounded-xl bg-purple-600">
                    <x-application-logo class="w-6 h-6 fill-current text-white" />
                </span>
                <span class="text-lg font-semibold tracking-tight">{{ config('app.name', 'Laravel') }}</span>
            </a>

            <div class="w-full sm:max-w-md bg-white px-6 py-8 shadow-sm rounded-2xl border border-gray-100">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-gray-400">&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}</p>
        </div>
    </body>
</html>
