<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

/**
 * Cambio de contraseña del propio usuario (moderador o administrador).
 * Es obligatorio en el primer ingreso (ver ForzarCambioPassword).
 */
class CambiarPasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.cambiar-password');
    }

    /**
     * Exige la contraseña actual y una nueva robusta y distinta. Al guardarla,
     * el middleware AuthenticateSession cierra las demás sesiones abiertas con
     * la contraseña anterior.
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'password_actual' => ['required', 'current_password'],
            'password' => [
                'required', 'confirmed', 'different:password_actual',
                Password::min(config('arequipa.password_min'))->letters()->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'password_actual.current_password' => 'La contraseña actual no es correcta.',
            'password.different' => 'La nueva contraseña debe ser distinta de la actual.',
        ], [
            'password_actual' => 'contraseña actual',
            'password' => 'nueva contraseña',
        ]);

        $request->user()->forceFill([
            'password' => $request->input('password'),
            'debe_cambiar_password' => false,
            'remember_token' => null,
        ])->save();

        $request->session()->regenerate();

        return redirect()->route('panel.reportes.index')->with('status', 'Contraseña actualizada.');
    }
}
