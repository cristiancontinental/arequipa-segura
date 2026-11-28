@extends('layouts.app')

@section('titulo', 'Mapa preventivo')

@push('estilos')
    {{-- Leaflet 1.9.4 (BSD-2-Clause). Ver README: Referencias y licencias. --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
@endpush

@section('contenido')
    <h1>Mapa preventivo</h1>
    <p class="bajada">Alertas de vecinos de toda la región Arequipa en los últimos 7 días, revisadas por un moderador. No son hechos confirmados ni deben usarse para señalar a personas.</p>

    {{-- Filtro por provincia: funciona sin JavaScript (formulario GET). --}}
    <form method="GET" action="{{ route('mapa') }}" class="filtro-provincia">
        <label for="filtro-provincia">Provincia</label>
        <div class="filtro-fila">
            <select id="filtro-provincia" name="provincia">
                <option value="">Toda la región</option>
                @foreach ($provincias as $opcion)
                    <option value="{{ $opcion }}" @selected($provincia === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>
            <button type="submit" class="boton boton-azul">Ver</button>
        </div>
    </form>

    <div id="mapa"
         data-url="{{ route('api.alertas', array_filter(['provincia' => $provincia])) }}"
         data-limites="{{ json_encode($limites) }}"
         role="img" aria-label="Mapa de calor con las zonas que tienen alertas recientes"></div>
    <p id="mapa-estado" class="conteo" aria-live="polite"></p>

    <h2>Alertas vigentes{{ $provincia ? ' en la provincia de '.$provincia : '' }}</h2>
    @if ($alertas->isEmpty())
        <p class="vacio">No hay alertas vigentes {{ $provincia ? 'en esta provincia' : '' }} por ahora. Si viste algo, puedes <a href="{{ route('reportes.create') }}">reportarlo sin crear una cuenta</a>.</p>
    @else
        <ul class="alertas">
            @foreach ($alertas as $alerta)
                @php($apariencia = \App\Support\Apariencia::categoria($alerta->categoria->nombre))
                <li class="alerta tono-{{ $apariencia['tono'] }}">
                    <div class="alerta-cabeza">
                        <span class="insignia insignia-chica"><x-icono :nombre="$apariencia['icono']" /></span>
                        <div>
                            <h3>{{ $alerta->categoria->nombre }}</h3>
                            @if ($alerta->distrito)
                                <p class="alerta-zona">{{ $alerta->distrito }}, {{ $alerta->provincia }}</p>
                            @endif
                        </div>
                    </div>
                    <p class="alerta-texto">{{ $alerta->descripcion }}</p>
                    <p class="alerta-fechas">
                        <span>Publicada {{ $alerta->aprobado_en?->diffForHumans() }}</span>
                        <span class="alerta-vence">Vence {{ $alerta->vence_en?->diffForHumans() }}</span>
                    </p>
                    <details>
                        <summary>Marcar como inapropiada</summary>
                        <form method="POST" action="{{ route('alertas.inapropiado', $alerta) }}">
                            @csrf
                            <label for="motivo-{{ $alerta->id }}">¿Qué tiene de inapropiada?</label>
                            <input id="motivo-{{ $alerta->id }}" name="motivo" type="text" minlength="5" maxlength="255" required>
                            <button type="submit" class="boton boton-gris">Enviar aviso</button>
                        </form>
                    </details>
                </li>
            @endforeach
        </ul>
    @endif
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    {{-- Leaflet.heat 0.2.0: mapa de calor (licencia por verificar, ver README). --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.heat/0.2.0/leaflet-heat.js"></script>
    <script src="{{ asset('js/mapa.js') }}"></script>
@endpush
