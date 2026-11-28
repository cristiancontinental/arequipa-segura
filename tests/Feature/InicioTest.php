<?php

namespace Tests\Feature;

use App\Models\ContactoEmergencia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pruebas de la pantalla de inicio y de las llamadas rápidas (1 toque). */
class InicioTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_inicio_muestra_llamadas_rapidas_con_enlace_tel(): void
    {
        ContactoEmergencia::create(['situacion' => 'incendio', 'servicio' => 'Bomberos', 'telefono' => '116', 'activo' => true]);
        ContactoEmergencia::create(['situacion' => 'peligro_taxi', 'servicio' => 'Policía Nacional', 'telefono' => '105', 'activo' => true]);

        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('tel:116', false)
            ->assertSee('tel:105', false);
    }

    public function test_el_inicio_no_muestra_contactos_inactivos(): void
    {
        ContactoEmergencia::create(['situacion' => 'incendio', 'servicio' => 'Oculto', 'telefono' => '999', 'activo' => false]);

        $this->get(route('inicio'))
            ->assertOk()
            ->assertDontSee('tel:999', false);
    }

    public function test_el_inicio_funciona_sin_contactos_configurados(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('Reportar una situación');
    }

    public function test_cada_llamada_rapida_usa_el_color_de_su_institucion(): void
    {
        ContactoEmergencia::create(['situacion' => 'incendio', 'servicio' => 'Bomberos', 'telefono' => '116', 'activo' => true]);
        ContactoEmergencia::create(['situacion' => 'violencia_familiar', 'servicio' => 'Línea 100 (Ministerio de la Mujer)', 'telefono' => '100', 'activo' => true]);

        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('tecla tono-bomberos', false)
            ->assertSee('tecla tono-linea100', false)
            // En la tecla se muestra el nombre corto del servicio.
            ->assertSee('<span class="tecla-servicio">Línea 100</span>', false);
    }
}
