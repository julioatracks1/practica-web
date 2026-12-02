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
    <body class="font-sans antialiased">
        @include("partials.server-badge")

        <div class="min-h-screen flex flex-col bg-gradient-to-br from-purple-700 via-purple-600 to-purple-900 text-white">
            <!-- Nav -->
            <header class="w-full">
                <div class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-white/15 ring-1 ring-white/30">
                            <x-application-logo class="w-6 h-6 fill-current text-white" />
                        </span>
                        <span class="text-lg font-semibold tracking-wide">{{ config('app.name', 'Laravel') }}</span>
                    </div>
                    <nav class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-lg bg-white text-purple-700 text-sm font-semibold hover:bg-purple-50 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-white/90 hover:text-white transition">Iniciar sesión</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-white text-purple-700 text-sm font-semibold hover:bg-purple-50 transition">Crear cuenta</a>
                            @endif
                        @endauth
                    </nav>
                </div>
            </header>

            <!-- Hero -->
            <main class="flex-1 flex items-center">
                <div class="max-w-6xl mx-auto px-6 py-16 w-full grid lg:grid-cols-2 gap-10 items-center">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-white/15 ring-1 ring-white/25 text-xs font-medium tracking-wide">Seguridad · 2FA</span>
                        <h1 class="mt-5 text-4xl sm:text-5xl font-bold leading-tight">
                            Tu cuenta, protegida con<br>verificación en dos pasos
                        </h1>
                        <p class="mt-4 text-purple-100/90 text-lg max-w-md">
                            Inicia sesión con tu contraseña y un código temporal (OTP) de tu app autenticadora.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-6 py-3 rounded-xl bg-white text-purple-700 font-semibold shadow-lg hover:bg-purple-50 transition">Ir al dashboard</a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-white text-purple-700 font-semibold shadow-lg hover:bg-purple-50 transition">Comenzar</a>
                                @endif
                                <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl ring-1 ring-white/40 text-white font-semibold hover:bg-white/10 transition">Iniciar sesión</a>
                            @endauth
                        </div>
                    </div>

                    <div class="hidden lg:flex justify-center">
                        <div class="w-72 rounded-3xl bg-white/10 ring-1 ring-white/25 backdrop-blur p-8 shadow-2xl">
                            <div class="flex items-center justify-center w-16 h-16 rounded-2xl bg-white text-purple-700 text-3xl font-bold mx-auto">🔒</div>
                            <div class="mt-6 space-y-3">
                                <div class="h-3 rounded-full bg-white/30"></div>
                                <div class="h-3 rounded-full bg-white/20 w-5/6"></div>
                                <div class="h-10 mt-4 rounded-lg bg-white text-purple-700 font-mono font-bold flex items-center justify-center tracking-[0.4em]">082&nbsp;419</div>
                                <div class="h-3 rounded-full bg-white/20 w-2/3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="w-full">
                <div class="max-w-6xl mx-auto px-6 py-6 text-xs text-purple-100/70">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }} · Laravel {{ Illuminate\Foundation\Application::VERSION }}
                </div>
            </footer>
        </div>
    </body>
</html>
