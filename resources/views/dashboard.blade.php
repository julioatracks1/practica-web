<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-700 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border-t-4 border-purple-600">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900">¡Hola, {{ Auth::user()->name }}! 👋</h3>
                    <p class="mt-1 text-gray-600">{{ __("You're logged in!") }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl">
                <div class="p-6 flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">Verificación en dos pasos (2FA)</h3>
                        @if (Auth::user()->two_factor_confirmed_at)
                            <p class="mt-1 text-sm text-green-600">✓ Activada — tu cuenta está protegida con un segundo factor.</p>
                        @else
                            <p class="mt-1 text-sm text-gray-600">Aún no la has activado.</p>
                        @endif
                    </div>
                    <a href="{{ route('two-factor.setup') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                        Administrar 2FA
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
