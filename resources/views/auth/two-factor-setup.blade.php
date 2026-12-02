@php $user = auth()->user(); @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-700 leading-tight">
            Verificación en dos pasos (2FA)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-xl border-t-4 border-purple-600 overflow-hidden">
                <div class="p-6 sm:p-8">

                    @if (session('status'))
                        <div class="mb-6 rounded-lg bg-purple-50 text-purple-800 px-4 py-3 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (! $user->two_factor_secret)
                        {{-- Estado 1: 2FA no activado --}}
                        <h3 class="text-lg font-semibold text-gray-900">Protege tu cuenta</h3>
                        <p class="mt-2 text-gray-600">
                            La verificación en dos pasos agrega un código temporal (OTP) además de tu contraseña.
                            Necesitas una app autenticadora (Google Authenticator, Authy, etc.).
                        </p>
                        <form method="POST" action="{{ url('/user/two-factor-authentication') }}" class="mt-6">
                            @csrf
                            <x-primary-button>Activar 2FA</x-primary-button>
                        </form>

                    @elseif (! $user->two_factor_confirmed_at)
                        {{-- Estado 2: activado pero sin confirmar --}}
                        <h3 class="text-lg font-semibold text-gray-900">Escanea el código QR</h3>
                        <p class="mt-2 text-gray-600">
                            Abre tu app autenticadora y escanea este código. Luego escribe el código de 6 dígitos para confirmar.
                        </p>

                        <div class="mt-6 flex flex-col sm:flex-row gap-6">
                            <div class="shrink-0 p-3 bg-white border border-gray-200 rounded-lg inline-block">
                                {!! $user->twoFactorQrCodeSvg() !!}
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-500">¿No puedes escanear? Ingresa esta clave a mano:</p>
                                <code class="mt-1 block break-all rounded bg-gray-100 px-3 py-2 text-sm text-purple-700">{{ decrypt($user->two_factor_secret) }}</code>

                                <p class="mt-4 text-sm font-semibold text-gray-700">Códigos de recuperación</p>
                                <p class="text-xs text-gray-500">Guárdalos en un lugar seguro: sirven si pierdes el teléfono.</p>
                                <div class="mt-2 grid grid-cols-2 gap-1 rounded bg-gray-100 p-3 font-mono text-xs text-gray-700">
                                    @foreach ($user->recoveryCodes() as $code)
                                        <span>{{ $code }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- Form para cancelar (desactivar); separado para no anidar forms --}}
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
                            <div class="mt-4 flex items-center gap-3">
                                <x-primary-button>Confirmar y activar</x-primary-button>
                                <button type="submit" form="cancelar-2fa" class="text-sm text-gray-500 hover:text-gray-700">Cancelar</button>
                            </div>
                        </form>

                    @else
                        {{-- Estado 3: 2FA confirmado --}}
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-green-100 text-green-600">✓</span>
                            <h3 class="text-lg font-semibold text-gray-900">Verificación en dos pasos activada</h3>
                        </div>
                        <p class="mt-2 text-gray-600">Tu cuenta está protegida. Te pediremos el código al iniciar sesión.</p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <form method="POST" action="{{ url('/user/two-factor-recovery-codes') }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-700 hover:bg-purple-200 text-sm font-semibold rounded-lg transition">
                                    Regenerar códigos de recuperación
                                </button>
                            </form>
                            <form method="POST" action="{{ url('/user/two-factor-authentication') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-50 text-red-600 hover:bg-red-100 text-sm font-semibold rounded-lg transition">
                                    Desactivar 2FA
                                </button>
                            </form>
                        </div>
                    @endif

                    <div class="mt-8 pt-4 border-t border-gray-100">
                        <a href="{{ route('dashboard') }}" class="text-sm text-purple-600 hover:text-purple-800">&larr; Volver al dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
