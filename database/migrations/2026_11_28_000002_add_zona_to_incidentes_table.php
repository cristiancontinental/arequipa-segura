<?php

use App\Support\RegionArequipa;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ampliación a toda la región Arequipa: cada reporte guarda su distrito y
 * provincia (datos públicos y generales, no identifican a nadie) para
 * mostrarlos en la lista de alertas y filtrar por provincia.
 * Los reportes que ya existen se completan a partir de sus coordenadas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('incidentes', function (Blueprint $table) {
            $table->string('distrito', 80)->nullable()->after('longitud_aprox');
            $table->string('provincia', 40)->nullable()->after('distrito');
            $table->index('provincia');
        });

        DB::table('incidentes')->orderBy('id')->each(function ($incidente) {
            $zona = RegionArequipa::ubicar((float) $incidente->latitud_aprox, (float) $incidente->longitud_aprox);
            if ($zona !== null) {
                DB::table('incidentes')->where('id', $incidente->id)->update([
                    'distrito' => $zona['distrito'],
                    'provincia' => $zona['provincia'],
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('incidentes', function (Blueprint $table) {
            $table->dropIndex(['provincia']);
            $table->dropColumn(['distrito', 'provincia']);
        });
    }
};
