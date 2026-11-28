<?php

/**
 * Configuración propia de Arequipa Segura.
 *
 * Centraliza las reglas del negocio que pueden cambiar sin tocar el código:
 * vigencia de las alertas, precisión de las coordenadas públicas y los
 * límites geográficos aceptados por el formulario de reportes.
 */
return [

    // Días que un reporte aprobado permanece visible en el mapa preventivo.
    'vigencia_dias' => 7,

    // Decimales con que se guardan las coordenadas (3 decimales ≈ 110 m),
    // para no revelar domicilios exactos.
    'decimales_coordenadas' => 3,

    // Rectángulo que encierra la región Arequipa (8 provincias, 109 distritos).
    // Es un primer filtro rápido; luego App\Support\RegionArequipa comprueba
    // que el punto esté dentro de un distrito de la región.
    'limites' => [
        'lat_min' => -17.32,
        'lat_max' => -14.60,
        'lng_min' => -75.11,
        'lng_max' => -70.78,
    ],

    /*
    | Cuenta inicial del administrador (corrección H01/H02).
    | Nunca se escriben contraseñas en el código: se leen de variables de
    | entorno que solo existen en el .env local o en el panel de Vercel.
    | Si faltan, el seeder no crea ninguna cuenta.
    */
    'admin_inicial' => [
        'nombre' => env('ADMIN_NAME', 'Administrador'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // Cuentas de demostración con contraseña aleatoria. Solo se crean si
    // SEED_DEMO=true y NUNCA en producción, aunque la variable esté activa.
    'sembrar_demo' => (bool) env('SEED_DEMO', false),

    // Longitud mínima de las contraseñas de moderadores y administradores.
    'password_min' => 12,
];
