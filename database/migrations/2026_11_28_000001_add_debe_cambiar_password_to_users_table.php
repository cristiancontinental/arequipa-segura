<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Corrección H01/H02 del informe de seguridad (CWE-798 / CWE-1392).
 *
 * Agrega la marca "debe_cambiar_password": las cuentas creadas por el seeder,
 * por el administrador o rotadas con el comando seguridad:rotar-cuentas-demo
 * deben cambiar su contraseña en el primer inicio de sesión.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('debe_cambiar_password')->default(false)->after('activo');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('debe_cambiar_password');
        });
    }
};
