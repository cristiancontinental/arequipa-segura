<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Corrección H01/H02 (CWE-1392): una cuenta marcada con
 * "debe_cambiar_password" (creada por el seeder, por el administrador o
 * rotada por comando) no puede usar el panel hasta definir su propia
 * contraseña.
 */
class ForzarCambioPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->debe_cambiar_password) {
            return redirect()->route('cuenta.password.edit')
                ->with('status', 'Por seguridad, debes cambiar tu contraseña antes de continuar.');
        }

        return $next($request);
    }
}
