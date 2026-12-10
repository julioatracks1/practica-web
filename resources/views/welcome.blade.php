<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900">
        @include("partials.server-badge")

        <div class="min-h-screen bg-white flex flex-col">
            <header class="border-b border-gray-100">
                <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-purple-600">
                            <x-application-logo class="w-5 h-5 fill-current text-white" />
                        </span>
                        <span class="font-semibold tracking-tight">{{ config('app.name', 'Laravel') }}</span>
                    </div>
                    <nav class="flex items-center gap-1 text-sm">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-lg bg-purple-600 text-white font-semibold hover:bg-purple-700 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-gray-600 font-medium hover:text-gray-900 transition">Iniciar sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-purple-600 text-white font-semibold hover:bg-purple-700 transition">Crear cuenta</a>
                            @endif
                        @endauth
                    </nav>
                </div>
            </header>

            <main class="flex-1 flex items-center">
                <div class="max-w-5xl mx-auto px-6 py-20 text-center">
                    <span class="inline-block px-3 py-1 rounded-full bg-purple-50 text-purple-700 text-xs font-semibold tracking-wide">Seguridad · 2FA</span>
                    <h1 class="mt-5 text-4xl sm:text-5xl font-bold tracking-tight">Verificación en dos pasos</h1>
                    <p class="mt-4 text-gray-500 max-w-md mx-auto">Tu contraseña y un código temporal (OTP) de tu app autenticadora.</p>
                    <div class="mt-8 flex items-center justify-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-6 py-3 rounded-xl bg-purple-600 text-white font-semibold hover:bg-purple-700 transition shadow-sm">Ir al dashboard</a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-purple-600 text-white font-semibold hover:bg-purple-700 transition shadow-sm">Comenzar</a>
                            @endif
                            <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl border border-gray-200 text-gray-700 font-semibold hover:bg-gray-50 transition">Iniciar sesión</a>
                        @endauth
                    </div>
                </div>
            </main>

            <footer class="border-t border-gray-100">
                <div class="max-w-5xl mx-auto px-6 py-5 text-xs text-gray-400">&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}</div>
            </footer>
        </div>
    </body>
</html>
