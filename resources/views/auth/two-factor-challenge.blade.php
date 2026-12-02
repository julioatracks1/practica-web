<x-guest-layout>
    <div x-data="{ recovery: false }">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-900">Verificación en dos pasos</h1>
            <p class="mt-1 text-sm text-gray-500" x-show="! recovery">
                Escribe el código de 6 dígitos de tu app autenticadora.
            </p>
            <p class="mt-1 text-sm text-gray-500" x-show="recovery" x-cloak>
                Escribe uno de tus códigos de recuperación.
            </p>
        </div>

        <form method="POST" action="{{ url('/two-factor-challenge') }}">
            @csrf

            <!-- Código TOTP -->
            <div x-show="! recovery">
                <x-input-label for="code" value="Código" />
                <x-text-input id="code" class="block mt-1 w-full tracking-[0.4em] text-center text-lg"
                              type="text" name="code" inputmode="numeric" autofocus autocomplete="one-time-code"
                              x-ref="code" placeholder="000000" />
                <x-input-error :messages="$errors->get('code')" class="mt-2" />
            </div>

            <!-- Código de recuperación -->
            <div x-show="recovery" x-cloak>
                <x-input-label for="recovery_code" value="Código de recuperación" />
                <x-text-input id="recovery_code" class="block mt-1 w-full"
                              type="text" name="recovery_code" autocomplete="one-time-code" x-ref="recovery_code" />
                <x-input-error :messages="$errors->get('recovery_code')" class="mt-2" />
            </div>

            <div class="mt-6">
                <x-primary-button class="w-full">Verificar</x-primary-button>
            </div>

            <div class="mt-4 text-center">
                <button type="button"
                        class="text-sm text-purple-600 hover:text-purple-800"
                        x-show="! recovery"
                        @click="recovery = true; $nextTick(() => $refs.recovery_code.focus())">
                    Usar un código de recuperación
                </button>
                <button type="button"
                        class="text-sm text-purple-600 hover:text-purple-800"
                        x-show="recovery" x-cloak
                        @click="recovery = false; $nextTick(() => $refs.code.focus())">
                    Usar la app autenticadora
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
