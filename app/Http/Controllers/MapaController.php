<?php

namespace App\Http\Controllers;

use App\Services\IncidenteService;
use App\Support\RegionArequipa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Mapa Preventivo: vista pública con las alertas aprobadas y vigentes. */
class MapaController extends Controller
{
    public function __construct(private IncidenteService $incidentes)
    {
    }

    /**
     * Página del mapa y lista de alertas (alternativa accesible al mapa).
     * Se puede filtrar por provincia de la región Arequipa (?provincia=Islay).
     */
    public function index(Request $request): View
    {
        $provincia = $this->provincia($request);

        return view('mapa', [
            'alertas' => $this->incidentes->vigentes($provincia),
            'provincias' => RegionArequipa::provincias(),
            'provincia' => $provincia,
            'limites' => RegionArequipa::limites(),
        ]);
    }

    /** Datos JSON del mapa de calor: solo coordenadas aproximadas y categoría. */
    public function datos(Request $request): JsonResponse
    {
        return response()->json($this->incidentes->puntosParaMapa($this->provincia($request)));
    }

    /** Solo se aceptan nombres de provincias existentes; cualquier otro valor se ignora. */
    private function provincia(Request $request): ?string
    {
        $provincia = $request->query('provincia');

        return in_array($provincia, RegionArequipa::provincias(), true) ? $provincia : null;
    }
}
