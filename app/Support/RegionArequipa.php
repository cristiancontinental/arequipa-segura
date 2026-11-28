<?php

namespace App\Support;

/**
 * Límites de la región Arequipa: 8 provincias y 109 distritos.
 *
 * Los datos están en resources/data/region-arequipa.json (fuentes y licencias
 * en resources/data/LEEME.md): para cada distrito, su código de ubigeo, la
 * ubicación de su capital y su contorno simplificado.
 *
 * Se usa para:
 *  - aceptar solo reportes dentro de la región (validación en el servidor);
 *  - guardar el distrito y la provincia de cada reporte, para mostrar la zona
 *    en la lista de alertas y filtrar por provincia.
 */
class RegionArequipa
{
    /**
     * Margen en kilómetros alrededor de los contornos. Los contornos están
     * simplificados y la costa puede quedar unos cientos de metros corrida.
     */
    public const MARGEN_KM = 3.0;

    /** @var array<int, array{ubigeo:string,provincia:string,distrito:string,lat:float,lng:float,poligono:array<int,array{0:float,1:float}>}>|null */
    private static ?array $distritos = null;

    /** @return array<int, array{ubigeo:string,provincia:string,distrito:string,lat:float,lng:float,poligono:array}> */
    public static function distritos(): array
    {
        return self::$distritos ??= json_decode(
            file_get_contents(resource_path('data/region-arequipa.json')),
            true,
            flags: JSON_THROW_ON_ERROR
        );
    }

    /** Provincias en el orden del ubigeo (Arequipa, Camaná, Caravelí, ...). */
    public static function provincias(): array
    {
        return array_values(array_unique(array_column(self::distritos(), 'provincia')));
    }

    /** @return array{ubigeo:string,provincia:string,distrito:string,lat:float,lng:float,poligono:array}|null */
    public static function porUbigeo(?string $ubigeo): ?array
    {
        foreach (self::distritos() as $distrito) {
            if ($distrito['ubigeo'] === $ubigeo) {
                return $distrito;
            }
        }

        return null;
    }

    /** Indica si el punto está dentro de la región (con el margen de tolerancia). */
    public static function contiene(float $lat, float $lng): bool
    {
        return self::ubicar($lat, $lng) !== null;
    }

    /**
     * Distrito y provincia de un punto.
     *
     * Si la persona eligió el distrito en la lista (ubigeo), se respeta esa
     * elección siempre que el punto esté cerca de ese distrito. Si no, se usa
     * el distrito que contiene el punto o, en la costa, el más cercano dentro
     * del margen. Devuelve null si el punto está fuera de la región.
     *
     * @return array{ubigeo:string,provincia:string,distrito:string}|null
     */
    public static function ubicar(float $lat, float $lng, ?string $ubigeo = null): ?array
    {
        $elegido = self::porUbigeo($ubigeo);
        if ($elegido !== null && self::distanciaKm($lat, $lng, $elegido['poligono']) <= 5.0) {
            return self::resumen($elegido);
        }

        $cercano = null;
        $menor = INF;

        foreach (self::distritos() as $distrito) {
            $distancia = self::distanciaKm($lat, $lng, $distrito['poligono']);
            if ($distancia === 0.0) {
                return self::resumen($distrito);
            }
            if ($distancia < $menor) {
                $menor = $distancia;
                $cercano = $distrito;
            }
        }

        return $menor <= self::MARGEN_KM ? self::resumen($cercano) : null;
    }

    /** Rectángulo que encierra la región: [[latSur, lngOeste], [latNorte, lngEste]]. */
    public static function limites(): array
    {
        $lats = [];
        $lngs = [];
        foreach (self::distritos() as $distrito) {
            foreach ($distrito['poligono'] as [$lat, $lng]) {
                $lats[] = $lat;
                $lngs[] = $lng;
            }
        }

        return [[min($lats), min($lngs)], [max($lats), max($lngs)]];
    }

    private static function resumen(array $distrito): array
    {
        return [
            'ubigeo' => $distrito['ubigeo'],
            'provincia' => $distrito['provincia'],
            'distrito' => $distrito['distrito'],
        ];
    }

    /**
     * Distancia aproximada (km) del punto al contorno; 0 si está dentro.
     * Usa una proyección plana local, suficiente para distancias cortas.
     */
    private static function distanciaKm(float $lat, float $lng, array $poligono): float
    {
        if (self::dentro($lat, $lng, $poligono)) {
            return 0.0;
        }

        $k = cos(deg2rad($lat));
        $menor = INF;
        $n = count($poligono);

        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $ax = ($poligono[$j][1] - $lng) * $k;
            $ay = $poligono[$j][0] - $lat;
            $dx = ($poligono[$i][1] - $lng) * $k - $ax;
            $dy = $poligono[$i][0] - $lat - $ay;
            $largo = $dx * $dx + $dy * $dy;
            $t = $largo > 0 ? max(0, min(1, -($ax * $dx + $ay * $dy) / $largo)) : 0;
            $menor = min($menor, hypot($ax + $t * $dx, $ay + $t * $dy));
        }

        return $menor * 111.32;
    }

    /** Algoritmo del rayo: ¿el punto está dentro del polígono? */
    private static function dentro(float $lat, float $lng, array $poligono): bool
    {
        $dentro = false;
        $n = count($poligono);

        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            [$yi, $xi] = $poligono[$i];
            [$yj, $xj] = $poligono[$j];
            if (($yi > $lat) !== ($yj > $lat) && $lng < ($xj - $xi) * ($lat - $yi) / ($yj - $yi) + $xi) {
                $dentro = ! $dentro;
            }
        }

        return $dentro;
    }
}
