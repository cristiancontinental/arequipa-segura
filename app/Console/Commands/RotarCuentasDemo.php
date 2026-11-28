<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Corrección H01/H02 del informe de seguridad (CWE-798 / CWE-1392).
 *
 * Inutiliza las cuentas de demostración cuyas contraseñas quedaron publicadas
 * en el repositorio (correos @arequipasegura.test):
 *  - les asigna una contraseña aleatoria nueva (la anterior deja de funcionar);
 *  - borra el token "recordarme";
 *  - desactiva a los moderadores de demostración;
 *  - obliga a cambiar la contraseña en el siguiente ingreso.
 *
 * Con --desactivar-todas también desactiva al administrador de demostración
 * (úsalo cuando ya exista un administrador real creado con ADMIN_EMAIL).
 *
 * Uso: php artisan seguridad:rotar-cuentas-demo [--desactivar-todas]
 */
class RotarCuentasDemo extends Command
{
    protected $signature = 'seguridad:rotar-cuentas-demo
                            {--desactivar-todas : Desactiva también el administrador de demostración}';

    protected $description = 'Cambia y desactiva las cuentas de demostración con contraseñas publicadas';

    public function handle(): int
    {
        $cuentas = User::where('email', 'like', '%@arequipasegura.test')->get();

        if ($cuentas->isEmpty()) {
            $this->info('No hay cuentas de demostración (@arequipasegura.test). Nada que rotar.');

            return self::SUCCESS;
        }

        $filas = [];

        foreach ($cuentas as $usuario) {
            $nueva = Str::password(24);
            $desactivar = $this->option('desactivar-todas') || ! $usuario->esAdministrador();

            $usuario->forceFill([
                'password' => $nueva,
                'remember_token' => null,
                'debe_cambiar_password' => true,
                'activo' => $desactivar ? false : $usuario->activo,
            ])->save();

            $filas[] = [
                $usuario->email,
                $usuario->rol,
                $usuario->activo ? 'activa' : 'desactivada',
                $usuario->activo ? $nueva : '(no se muestra)',
            ];
        }

        $this->table(['Correo', 'Rol', 'Estado', 'Contraseña temporal'], $filas);
        $this->warn('Guarda la contraseña temporal en un lugar seguro: no se volverá a mostrar.');
        $this->warn('Al ingresar se pedirá cambiarla. Cambia también el correo del administrador desde el panel.');

        return self::SUCCESS;
    }
}
