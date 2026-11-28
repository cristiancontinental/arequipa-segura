<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\ContactoEmergencia;
use App\Models\Incidente;
use App\Models\User;
use App\Support\RegionArequipa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Datos iniciales: cuenta del administrador, categorías y contactos de emergencia.
 *
 * Seguridad (hallazgos H01 y H02 del informe docente, CWE-798 / CWE-1392):
 * - Este archivo NO contiene contraseñas. La cuenta del administrador se crea
 *   solo si existen las variables de entorno ADMIN_EMAIL y ADMIN_PASSWORD.
 * - Las cuentas de demostración solo se crean con SEED_DEMO=true, con una
 *   contraseña aleatoria que se muestra una sola vez en la consola, y nunca
 *   en producción.
 * - Toda cuenta creada aquí debe cambiar su contraseña al primer ingreso.
 * Los reportes de ejemplo solo se crean en entorno local (APP_ENV=local).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->crearAdministradorInicial();
        $this->crearCuentasDemo();

        $taxis = Categoria::firstOrCreate(['nombre' => 'Falsos taxis']);
        $robos = Categoria::firstOrCreate(['nombre' => 'Robos en viviendas']);
        $incendios = Categoria::firstOrCreate(['nombre' => 'Incendios']);

        if (ContactoEmergencia::count() === 0) {
                        ContactoEmergencia::insert([
                ['situacion' => 'incendio', 'servicio' => 'Bomberos', 'telefono' => '116',
                    'instruccion' => 'Aléjate del lugar y llama a los Bomberos.', 'activo' => true],
                ['situacion' => 'violencia_familiar', 'servicio' => 'Línea 100 (Ministerio de la Mujer)', 'telefono' => '100',
                    'instruccion' => 'Si estás en peligro inmediato, busca un lugar seguro y llama.', 'activo' => true],
                ['situacion' => 'peligro_taxi', 'servicio' => 'Policía Nacional', 'telefono' => '105',
                    'instruccion' => 'Si es posible, comparte tu ubicación con alguien de confianza (botón SOS).', 'activo' => true],
                ['situacion' => 'robo_vivienda', 'servicio' => 'Policía Nacional', 'telefono' => '105',
                    'instruccion' => 'No te enfrentes a los delincuentes; resguárdate y llama al 105.', 'activo' => true],
                ['situacion' => 'otra', 'servicio' => 'Salud (SAMU)', 'telefono' => '106',
                    'instruccion' => 'Para emergencias médicas.', 'activo' => true],
            ]);

        }

        if (app()->environment('local') && Incidente::count() === 0) {
            $ejemplos = [
                [$taxis, -16.380, -71.560, 'Un auto sin placa visible ofreció llevarme y cambió de ruta.'],
                [$taxis, -16.430, -71.500, 'Conductor que no coincidía con la foto de la aplicación de transporte.'],
                [$robos, -16.392, -71.547, 'Intentaron forzar la puerta de una casa que estaba sola durante el día.'],
                [$robos, -16.395, -71.520, 'Vecinos comentan robos recientes en esta cuadra.'],
                [$taxis, -16.370, -71.540, 'Vehículo sin identificación pidiendo a pasajeros que suban rápido.'],
                // Ejemplos fuera de la ciudad: la aplicación cubre toda la región Arequipa.
                [$robos, -17.029, -72.016, 'Intentaron ingresar a una vivienda cerca del malecón.'],
                [$taxis, -16.624, -72.711, 'Auto sin placa ofrecía llevar pasajeros desde el terminal.'],
            ];

            foreach ($ejemplos as [$categoria, $lat, $lng, $texto]) {
                $zona = RegionArequipa::ubicar($lat, $lng);

                Incidente::create([
                    'categoria_id' => $categoria->id,
                    'descripcion' => $texto,
                    'latitud_aprox' => $lat,
                    'longitud_aprox' => $lng,
                    'distrito' => $zona['distrito'] ?? null,
                    'provincia' => $zona['provincia'] ?? null,
                    'estado' => Incidente::ESTADO_APROBADO,
                    'aprobado_en' => now()->subDays(1),
                    'vence_en' => now()->addDays(6),
                ]);
            }
        }
    }

    /**
     * Crea (o actualiza) el administrador a partir de ADMIN_EMAIL y
     * ADMIN_PASSWORD. Si faltan, no crea nada: así ninguna contraseña
     * conocida queda publicada en el repositorio.
     */
    private function crearAdministradorInicial(): void
    {
        $datos = config('arequipa.admin_inicial');

        if (empty($datos['email']) || empty($datos['password'])) {
            $this->command?->warn('ADMIN_EMAIL o ADMIN_PASSWORD no están definidos: no se creó la cuenta de administrador.');

            return;
        }

        if (mb_strlen($datos['password']) < config('arequipa.password_min')) {
            throw new \RuntimeException('ADMIN_PASSWORD debe tener al menos '.config('arequipa.password_min').' caracteres.');
        }

        User::updateOrCreate(['email' => $datos['email']], [
            'name' => $datos['nombre'],
            'password' => $datos['password'],
            'rol' => User::ROL_ADMINISTRADOR,
            'activo' => true,
            'debe_cambiar_password' => true,
        ]);
    }

    /**
     * Cuentas para probar la aplicación en la computadora de cada integrante.
     * La contraseña es aleatoria y se muestra solo en la consola.
     */
    private function crearCuentasDemo(): void
    {
        if (! config('arequipa.sembrar_demo') || app()->environment('production')) {
            return;
        }

        foreach ([
            ['demo.admin@arequipasegura.test', 'Administrador demo', User::ROL_ADMINISTRADOR],
            ['demo.moderador@arequipasegura.test', 'Moderador demo', User::ROL_MODERADOR],
        ] as [$email, $nombre, $rol]) {
            $password = Str::password(16);

            User::updateOrCreate(['email' => $email], [
                'name' => $nombre,
                'password' => $password,
                'rol' => $rol,
                'activo' => true,
                'debe_cambiar_password' => true,
            ]);

            $this->command?->info("Cuenta demo: {$email} / {$password} (cámbiala al ingresar)");
        }
    }
}
