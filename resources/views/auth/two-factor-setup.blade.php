@php $user = auth()->user(); @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-700 leading-tight">Verificación en dos pasos</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl border border-gray-100 p-6 sm:p-8">

                @if (session('status'))
                    <div class="mb-6 rounded-lg bg-purple-50 text-purple-800 px-4 py-3 text-sm">{{ session('status') }}</div>
                @endif

                @if (! $user->two_factor_secret)
                    {{-- Paso 1: activar --}}
                    <h3 class="text-lg font-semibold text-gray-900">Activa tu segundo factor</h3>
                    <p class="mt-1 text-sm text-gray-500">Necesitas una app autenticadora (Google Authenticator, Authy…).</p>
                    <form method="POST" action="{{ url('/user/two-factor-authentication') }}" class="mt-5">
                        @csrf
                        <x-primary-button>Activar 2FA</x-primary-button>
                    </form>

                @elseif (! $user->two_factor_confirmed_at)
                    {{-- Paso 2: escanear y confirmar --}}
                    <h3 class="text-lg font-semibold text-gray-900">Escanea el código</h3>
                    <p class="mt-1 text-sm text-gray-500">Escanéalo en tu app y escribe el código de 6 dígitos.</p>

                    <div class="mt-5 flex flex-col sm:flex-row gap-6">
                        <div class="shrink-0 p-3 bg-white border border-gray-200 rounded-lg self-start">
                            {!! $user->twoFactorQrCodeSvg() !!}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs text-gray-500">O ingresa esta clave a mano:</p>
                            <code class="mt-1 block break-all rounded bg-gray-100 px-3 py-2 text-sm text-purple-700">{{ decrypt($user->two_factor_secret) }}</code>

                            <p class="mt-4 text-xs font-semibold text-gray-700">Códigos de recuperación</p>
                            <div class="mt-1 grid grid-cols-2 gap-1 rounded bg-gray-100 p-3 font-mono text-xs text-gray-700">
                                @foreach ($user->recoveryCodes() as $code)
                                    <span>{{ $code }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Form de cancelar, separado para no anidar forms --}}
                    <form id="cancelar-2fa" method="POST" action="{{ url('/user/two-factor-authentication') }}">
                        @csrf
                        @method('DELETE')
                    </form>

                    <form method="POST" action="{{ url('/user/confirmed-two-factor-authentication') }}" class="mt-6">
                        @csrf
                        <x-input-label for="code" value="Código de confirmación" />
                        <x-text-input id="code" name="code" type="text" inputmode="numeric"
                                      class="block mt-1 w-full max-w-xs tracking-[0.4em] text-center text-lg"
                                      placeholder="000000" autofocus autocomplete="one-time-code" />
                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                        <div class="mt-4 flex items-center gap-4">
                            <x-primary-button>Confirmar y activar</x-primary-button>
                            <button type="submit" form="cancelar-2fa" class="text-sm text-gray-500 hover:text-gray-700">Cancelar</button>
                        </div>
                    </form>

                @else
                    {{-- Paso 3: activado --}}
                    <div class="flex items-center gap-2">
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-green-100 text-green-600">✓</span>
                        <h3 class="text-lg font-semibold text-gray-900">2FA activada</h3>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Te pediremos el código al iniciar sesión.</p>

                    <div class="mt-5 flex flex-wrap gap-3">
                        <form method="POST" action="{{ url('/user/two-factor-recovery-codes') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-700 hover:bg-purple-200 text-sm font-semibold rounded-lg transition">Regenerar códigos</button>
                        </form>
                        <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-50 text-red-600 hover:bg-red-100 text-sm font-semibold rounded-lg transition">Desactivar</button>
                        </form>
                    </div>
                @endif

                <div class="mt-8 pt-4 border-t border-gray-100">
                    <a href="{{ route('dashboard') }}" class="text-sm text-purple-600 hover:text-purple-800">&larr; Volver al dashboard</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
