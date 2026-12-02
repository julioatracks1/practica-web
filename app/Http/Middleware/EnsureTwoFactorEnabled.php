<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorEnabled
{
    /**
     * Obliga a los usuarios autenticados a configurar su 2FA.
     *
     * El reto / la configuración del OTP ocurre al iniciar sesión, NUNCA en el
     * registro. Si un usuario entra sin haber confirmado su 2FA, se le redirige
     * a la página de activación. Se permiten las rutas necesarias para poder
     * configurarlo y para cerrar sesión.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && is_null($user->two_factor_confirmed_at) && ! $this->isAllowed($request)) {
            return redirect()->route('two-factor.setup');
        }

        return $next($request);
    }

    /**
     * Rutas que un usuario sin 2FA confirmado SÍ puede usar (para poder activarlo).
     */
    protected function isAllowed(Request $request): bool
    {
        return $request->routeIs('two-factor.setup')
            || $request->is('user/two-factor-authentication')
            || $request->is('user/confirmed-two-factor-authentication')
            || $request->is('user/two-factor-qr-code')
            || $request->is('user/two-factor-recovery-codes')
            || $request->is('user/two-factor-secret-key')
            || $request->is('logout')
            || $request->routeIs('logout');
    }
}
