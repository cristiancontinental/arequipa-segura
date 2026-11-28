<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Incidente;
use App\Support\RegionArequipa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pruebas de la ampliación a toda la región Arequipa (8 provincias, 109 distritos). */
class RegionArequipaTest extends TestCase
{
    use RefreshDatabase;

    private function reportar(float $lat, float $lng, ?string $ubigeo = null)
    {
        $categoria = Categoria::create(['nombre' => 'Robos en viviendas', 'activa' => true]);

        return $this->post(route('reportes.store'), array_filter([
            'categoria_id' => $categoria->id,
            'descripcion' => 'Vecinos comentan robos recientes en la zona.',
            'latitud' => $lat,
            'longitud' => $lng,
            'ubigeo' => $ubigeo,
        ]));
    }

    public function test_los_datos_tienen_las_8_provincias_y_los_109_distritos(): void
    {
        $this->assertCount(109, RegionArequipa::distritos());
        $this->assertSame(
            ['Arequipa', 'Camaná', 'Caravelí', 'Castilla', 'Caylloma', 'Condesuyos', 'Islay', 'La Unión'],
            RegionArequipa::provincias()
        );
    }

    public function test_ubica_puntos_de_distintas_provincias(): void
    {
        $this->assertSame('Arequipa', RegionArequipa::ubicar(-16.3989, -71.5369)['distrito']);
        $this->assertSame('Islay', RegionArequipa::ubicar(-17.0300, -72.0150)['provincia']);
        $this->assertSame('Chivay', RegionArequipa::ubicar(-15.6380, -71.6010)['distrito']);
    }

    public function test_rechaza_puntos_de_otras_regiones(): void
    {
        $this->assertFalse(RegionArequipa::contiene(-15.4997, -70.1333)); // Juliaca (Puno)
        $this->assertFalse(RegionArequipa::contiene(-17.1950, -70.9350)); // Moquegua
        $this->assertFalse(RegionArequipa::contiene(-14.8300, -74.9400)); // Nazca (Ica)
    }

    public function test_un_reporte_en_mollendo_se_guarda_con_su_provincia(): void
    {
        $this->reportar(-17.0291, -72.0163)->assertSessionHasNoErrors();

        $incidente = Incidente::firstOrFail();
        $this->assertSame('Mollendo', $incidente->distrito);
        $this->assertSame('Islay', $incidente->provincia);
    }

    public function test_se_respeta_el_distrito_elegido_en_la_lista(): void
    {
        // La capital de Camaná cae justo en el borde de su contorno simplificado.
        $this->reportar(-16.6247, -72.7113, '040201')->assertSessionHasNoErrors();

        $this->assertSame('Camaná', Incidente::firstOrFail()->distrito);
    }

    public function test_el_servidor_rechaza_un_reporte_fuera_de_la_region(): void
    {
        // Moquegua está dentro del rectángulo de config/arequipa.php, pero fuera de la región.
        $this->reportar(-17.1950, -70.9350)->assertSessionHasErrors('latitud');
        $this->assertDatabaseCount('incidentes', 0);
    }

    public function test_el_formulario_lista_los_109_distritos(): void
    {
        $html = $this->get(route('reportes.create'))->assertOk()->getContent();

        $this->assertSame(109, substr_count($html, 'data-provincia="'));
        $this->assertStringContainsString('<optgroup label="Caylloma">', $html);
    }

    public function test_el_mapa_filtra_las_alertas_por_provincia(): void
    {
        $categoria = Categoria::create(['nombre' => 'Falsos taxis', 'activa' => true]);
        foreach ([['Cayma', 'Arequipa', 'Alerta en la ciudad'], ['Mollendo', 'Islay', 'Alerta en la costa']] as [$distrito, $provincia, $texto]) {
            Incidente::create([
                'categoria_id' => $categoria->id, 'descripcion' => $texto,
                'latitud_aprox' => -16.4, 'longitud_aprox' => -71.5,
                'distrito' => $distrito, 'provincia' => $provincia,
                'estado' => Incidente::ESTADO_APROBADO, 'aprobado_en' => now(), 'vence_en' => now()->addDays(7),
            ]);
        }

        $this->get(route('mapa', ['provincia' => 'Islay']))
            ->assertOk()
            ->assertSee('Alerta en la costa')
            ->assertDontSee('Alerta en la ciudad')
            ->assertSee('Mollendo, Islay');

        $this->getJson(route('api.alertas', ['provincia' => 'Islay']))->assertJsonCount(1);

        // Un valor que no es una provincia se ignora y se muestra toda la región.
        $this->get(route('mapa', ['provincia' => '<script>']))->assertOk()->assertSee('Alerta en la ciudad');
    }
}
