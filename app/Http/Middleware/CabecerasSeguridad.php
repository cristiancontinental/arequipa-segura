<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Corrección H03 del informe de seguridad (CWE-693 / CWE-1021, OWASP A05).
 *
 * Agrega a todas las respuestas una política de seguridad de contenido (CSP)
 * restrictiva y otras cabeceras de defensa en profundidad:
 *  - Scripts y estilos solo del propio sitio y de cdnjs (Leaflet); no se
 *    permite JavaScript en línea ni eval.
 *  - Imágenes del propio sitio, de las teselas de OpenStreetMap y de cdnjs.
 *  - frame-ancestors 'none' y X-Frame-Options: DENY contra el clickjacking.
 *  - HSTS (solo por HTTPS) para forzar conexiones cifradas (CWE-319).
 *  - Permissions-Policy: la ubicación solo la puede pedir este sitio.
 */
class CabecerasSeguridad
{
    public function handle(Request $request, Closure $next): Response
    {
        $respuesta = $next($request);

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' https://cdnjs.cloudflare.com",
            "style-src 'self' https://cdnjs.cloudflare.com",
            "img-src 'self' data: blob: https://tile.openstreetmap.org https://*.tile.openstreetmap.org https://cdnjs.cloudflare.com",
            "font-src 'self'",
            "connect-src 'self' https://cdnjs.cloudflare.com",

            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ]);

        if ($request->isSecure()) {
            $csp .= '; upgrade-insecure-requests';
            $respuesta->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $respuesta->headers->set('Content-Security-Policy', $csp);
        $respuesta->headers->set('X-Frame-Options', 'DENY');
        $respuesta->headers->set('X-Content-Type-Options', 'nosniff');
        $respuesta->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $respuesta->headers->set('Permissions-Policy', 'geolocation=(self), camera=(), microphone=(), payment=()');
        $respuesta->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        return $respuesta;
    }
}
