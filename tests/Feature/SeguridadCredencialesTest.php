<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pruebas de las correcciones H01 y H02 del informe de seguridad docente:
 * credenciales por defecto/embebidas (CWE-798 / CWE-1392, OWASP A07).
 */
class SeguridadCredencialesTest extends TestCase
{
    use RefreshDatabase;

    private function sinAdminInicial(): void
    {
        config(['arequipa.admin_inicial.email' => null, 'arequipa.admin_inicial.password' => null]);
    }

    public function test_el_seeder_no_contiene_contrasenas_escritas_en_el_codigo(): void
    {
        $codigo = file_get_contents(database_path('seeders/DatabaseSeeder.php'));

        $this->assertStringNotContainsString('Admin#2026', $codigo);
        $this->assertStringNotContainsString('Moderador#2026', $codigo);
        $this->assertDoesNotMatchRegularExpression("/'password'\\s*=>\\s*'[^']+'/", $codigo);
    }

    public function test_sin_variables_de_entorno_el_seeder_no_crea_cuentas(): void
    {
        $this->sinAdminInicial();
        config(['arequipa.sembrar_demo' => false]);

        $this->seed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_el_seeder_crea_el_administrador_desde_variables_de_entorno(): void
    {
        config([
            'arequipa.admin_inicial.email' => 'responsable@ejemplo.pe',
            'arequipa.admin_inicial.password' => 'Clave-Desde-Entorno-2026',
            'arequipa.sembrar_demo' => false,
        ]);

        $this->seed();

        $admin = User::where('email', 'responsable@ejemplo.pe')->firstOrFail();
        $this->assertTrue($admin->esAdministrador());
        $this->assertTrue($admin->debe_cambiar_password);
        $this->assertTrue(Hash::check('Clave-Desde-Entorno-2026', $admin->password));
        $this->assertDatabaseMissing('users', ['email' => 'moderador@arequipasegura.test']);
    }

    public function test_las_cuentas_demo_nunca_se_crean_en_produccion(): void
    {
        $this->sinAdminInicial();
        config(['arequipa.sembrar_demo' => true]);
        $this->app['env'] = 'production';

        // Se ejecuta el seeder directamente: "db:seed" pide confirmación en producción.
        $this->app->make(\Database\Seeders\DatabaseSeeder::class)->run();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_las_credenciales_publicadas_no_permiten_ingresar_despues_del_seeder(): void
    {
        $this->sinAdminInicial();
        $this->seed();

        $this->post(route('login.store'), ['email' => 'admin@arequipasegura.test', 'password' => 'Admin#2026'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_el_comando_rota_y_desactiva_las_cuentas_demo(): void
    {
        $admin = User::factory()->create(['email' => 'admin@arequipasegura.test', 'password' => 'Admin#2026', 'rol' => 'administrador']);
        $moderador = User::factory()->create(['email' => 'moderador@arequipasegura.test', 'password' => 'Moderador#2026', 'rol' => 'moderador']);

        $this->artisan('seguridad:rotar-cuentas-demo')->assertSuccessful();

        $admin->refresh();
        $moderador->refresh();
        $this->assertFalse(Hash::check('Admin#2026', $admin->password));
        $this->assertFalse(Hash::check('Moderador#2026', $moderador->password));
        $this->assertTrue($admin->debe_cambiar_password);
        $this->assertFalse($moderador->activo);

        $this->post(route('login.store'), ['email' => 'admin@arequipasegura.test', 'password' => 'Admin#2026'])
            ->assertSessionHasErrors('email');
    }

    public function test_el_comando_puede_desactivar_tambien_al_administrador_demo(): void
    {
        $admin = User::factory()->create(['email' => 'admin@arequipasegura.test', 'rol' => 'administrador']);

        $this->artisan('seguridad:rotar-cuentas-demo', ['--desactivar-todas' => true])->assertSuccessful();

        $this->assertFalse($admin->refresh()->activo);
    }

    public function test_un_usuario_con_clave_temporal_debe_cambiarla_antes_de_usar_el_panel(): void
    {
        $usuario = User::factory()->create(['rol' => 'administrador', 'debe_cambiar_password' => true]);

        $this->actingAs($usuario)->get(route('panel.reportes.index'))
            ->assertRedirect(route('cuenta.password.edit'));
        $this->actingAs($usuario)->get(route('admin.usuarios.index'))
            ->assertRedirect(route('cuenta.password.edit'));
    }

    public function test_el_cambio_de_contrasena_rechaza_una_clave_debil(): void
    {
        $usuario = User::factory()->create(['rol' => 'moderador', 'password' => 'Temporal-Clave-2026', 'debe_cambiar_password' => true]);

        $this->actingAs($usuario)->put(route('cuenta.password.update'), [
            'password_actual' => 'Temporal-Clave-2026',
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ])->assertSessionHasErrors('password');

        $this->assertTrue($usuario->refresh()->debe_cambiar_password);
    }

    public function test_el_cambio_de_contrasena_exige_la_clave_actual(): void
    {
        $usuario = User::factory()->create(['rol' => 'moderador', 'password' => 'Temporal-Clave-2026', 'debe_cambiar_password' => true]);

        $this->actingAs($usuario)->put(route('cuenta.password.update'), [
            'password_actual' => 'otra-clave',
            'password' => 'Nueva-Clave-Segura-2026!',
            'password_confirmation' => 'Nueva-Clave-Segura-2026!',
        ])->assertSessionHasErrors('password_actual');
    }

    public function test_al_cambiar_la_contrasena_se_puede_usar_el_panel(): void
    {
        $usuario = User::factory()->create(['rol' => 'moderador', 'password' => 'Temporal-Clave-2026', 'debe_cambiar_password' => true]);

        $this->actingAs($usuario)->put(route('cuenta.password.update'), [
            'password_actual' => 'Temporal-Clave-2026',
            'password' => 'Nueva-Clave-Segura-2026!',
            'password_confirmation' => 'Nueva-Clave-Segura-2026!',
        ])->assertRedirect(route('panel.reportes.index'));

        $usuario->refresh();
        $this->assertFalse($usuario->debe_cambiar_password);
        $this->assertTrue(Hash::check('Nueva-Clave-Segura-2026!', $usuario->password));
        $this->actingAs($usuario)->get(route('panel.reportes.index'))->assertOk();
    }

    public function test_el_usuario_creado_por_el_administrador_debe_cambiar_su_clave(): void
    {
        $admin = User::factory()->create(['rol' => 'administrador']);

        $this->actingAs($admin)->post(route('admin.usuarios.store'), [
            'name' => 'Moderadora',
            'email' => 'moderadora@ejemplo.pe',
            'rol' => 'moderador',
            'password' => 'ClaveTemporal2026',
            'activo' => '1',
        ])->assertRedirect(route('admin.usuarios.index'));

        $this->assertTrue(User::where('email', 'moderadora@ejemplo.pe')->firstOrFail()->debe_cambiar_password);
    }

    public function test_el_administrador_no_puede_asignar_una_clave_debil(): void
    {
        $admin = User::factory()->create(['rol' => 'administrador']);

        $this->actingAs($admin)->post(route('admin.usuarios.store'), [
            'name' => 'Moderadora',
            'email' => 'moderadora@ejemplo.pe',
            'rol' => 'moderador',
            'password' => 'password',
            'activo' => '1',
        ])->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'moderadora@ejemplo.pe']);
    }
}
