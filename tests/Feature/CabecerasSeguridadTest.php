<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de la corrección H03 del informe de seguridad docente:
 * ausencia de Content-Security-Policy (CWE-693 / CWE-1021, OWASP A05).
 */
class CabecerasSeguridadTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_paginas_envian_una_csp_restrictiva(): void
    {
        foreach (['inicio', 'mapa', 'reportes.create', 'emergencias', 'login'] as $ruta) {
            $respuesta = $this->get(route($ruta))->assertOk();
            $csp = $respuesta->headers->get('Content-Security-Policy');

            $this->assertNotNull($csp, "Falta la CSP en {$ruta}");
            $this->assertStringContainsString("default-src 'self'", $csp);
            $this->assertStringContainsString("frame-ancestors 'none'", $csp);
            $this->assertStringContainsString("object-src 'none'", $csp);
            $this->assertStringNotContainsString('unsafe-inline', $csp);
            $this->assertStringNotContainsString('unsafe-eval', $csp);
            $respuesta->assertHeader('X-Frame-Options', 'DENY');
            $respuesta->assertHeader('X-Content-Type-Options', 'nosniff');
        }
    }

    public function test_por_https_se_envia_hsts(): void
    {
        $this->get('https://localhost/')
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
    }

    public function test_las_vistas_no_tienen_javascript_en_linea(): void
    {
        foreach (glob(resource_path('views/**/*.blade.php')) + glob(resource_path('views/*.blade.php')) as $vista) {
            $html = file_get_contents($vista);

            $this->assertDoesNotMatchRegularExpression('/\son[a-z]+\s*=\s*"/i', $html, "Manejador en línea en {$vista}");
            $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html, "Script en línea en {$vista}");
        }
    }
}
