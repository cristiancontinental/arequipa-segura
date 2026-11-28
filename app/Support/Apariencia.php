<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Ícono y color de cada situación de emergencia y de cada categoría de reporte.
 *
 * Los colores siguen a la institución que atiende (Bomberos en rojo, Policía en
 * verde, Línea 100 en morado, SAMU en azul) para que las personas reconozcan
 * cada opción sin leer todo el texto, como pidieron en la prueba de usabilidad.
 */
class Apariencia
{
    /** @var array<string, array{icono: string, tono: string}> */
    private const SITUACIONES = [
        'incendio' => ['icono' => 'llama', 'tono' => 'bomberos'],
        'peligro_taxi' => ['icono' => 'auto', 'tono' => 'policia'],
        'violencia_familiar' => ['icono' => 'corazon', 'tono' => 'linea100'],
        'robo_vivienda' => ['icono' => 'casa', 'tono' => 'policia'],
        'otra' => ['icono' => 'cruz', 'tono' => 'salud'],
    ];

    /** @return array{icono: string, tono: string} */
    public static function situacion(string $situacion): array
    {
        return self::SITUACIONES[$situacion] ?? ['icono' => 'escudo', 'tono' => 'neutro'];
    }

    /**
     * La categoría se reconoce por su nombre, porque el administrador puede
     * crear categorías nuevas; las desconocidas usan un ícono genérico.
     *
     * @return array{icono: string, tono: string}
     */
    public static function categoria(string $nombre): array
    {
        $nombre = Str::lower(Str::ascii($nombre));

        return match (true) {
            str_contains($nombre, 'taxi') => ['icono' => 'auto', 'tono' => 'taxi'],
            str_contains($nombre, 'vivienda') || str_contains($nombre, 'robo') => ['icono' => 'casa', 'tono' => 'vivienda'],
            str_contains($nombre, 'incendio') || str_contains($nombre, 'fuego') => ['icono' => 'llama', 'tono' => 'bomberos'],
            default => ['icono' => 'alerta', 'tono' => 'neutro'],
        };
    }
}
