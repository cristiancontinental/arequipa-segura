@extends('layouts.app')

@section('titulo', 'Reportar una situación')

@push('estilos')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css">
@endpush


@section('contenido')
    <h1>Reportar una situación</h1>
    <p class="bajada">No necesitas cuenta ni te pedimos datos. Un moderador lo revisa antes de publicarlo. No escribas nombres ni datos de otras personas.</p>

    <form id="form-reporte" method="POST" action="{{ route('reportes.store') }}" enctype="multipart/form-data" novalidate>
        @csrf

        <fieldset class="paso">
            <legend>1. ¿Qué viste?</legend>
            <div class="categorias">
                @foreach ($categorias as $categoria)
                    @php($apariencia = \App\Support\Apariencia::categoria($categoria->nombre))
                    <label class="categoria-opcion tono-{{ $apariencia['tono'] }}">
                        <input type="radio" name="categoria_id" value="{{ $categoria->id }}" @checked(old('categoria_id') == $categoria->id) required>
                        <span class="insignia"><x-icono :nombre="$apariencia['icono']" /></span>
                        <span class="categoria-nombre">{{ $categoria->nombre }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <fieldset class="paso">
            <legend>2. Cuéntalo en pocas palabras</legend>
            <label for="descripcion" class="solo-lectores">Descripción</label>
            <textarea id="descripcion" name="descripcion" rows="3" minlength="10" maxlength="500" required placeholder="Ej.: Un auto sin placa ofreció llevarme y cambió de ruta.">{{ old('descripcion') }}</textarea>
        </fieldset>

        <fieldset class="paso">
            <legend>3. ¿En qué zona?</legend>
            {{-- Región Arequipa: 8 provincias y 109 distritos. Al elegir la provincia,
                 la lista de distritos se reduce a los de esa provincia (reportar.js). --}}
            <label for="provincia">Provincia</label>
            <select id="provincia">
                <option value="">Todas las provincias</option>
                @foreach ($distritos->keys() as $provincia)
                    <option value="{{ $provincia }}">{{ $provincia }}</option>
                @endforeach
            </select>

            <label for="zona">Distrito</label>
            <select id="zona" name="ubigeo">
                <option value="">Elige el distrito</option>
                @foreach ($distritos as $provincia => $lista)
                    <optgroup label="{{ $provincia }}">
                        @foreach ($lista as $distrito)
                            <option value="{{ $distrito['ubigeo'] }}" data-lat="{{ $distrito['lat'] }}" data-lng="{{ $distrito['lng'] }}"
                                    data-provincia="{{ $provincia }}" @selected(old('ubigeo') === $distrito['ubigeo'])>{{ $distrito['distrito'] }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>

            <details class="afinar" id="afinar">
                <summary>Afinar en el mapa (opcional)</summary>
                <p class="nota">Toca el mapa para mover el punto. Se guardará de forma aproximada (unos 100 metros).</p>
                <div id="mapa-reporte" aria-label="Mapa para marcar la ubicación aproximada"></div>
                <button type="button" id="usar-ubicacion" class="boton boton-gris">Usar mi ubicación actual (opcional)</button>
            </details>

            <p id="ubicacion-estado" class="nota" aria-live="polite"></p>
            <input type="hidden" id="latitud" name="latitud" value="{{ old('latitud') }}">
            <input type="hidden" id="longitud" name="longitud" value="{{ old('longitud') }}">
        </fieldset>

        <details class="afinar">
            <summary>Agregar una fotografía (opcional)</summary>
            <label for="evidencia">JPG o PNG de hasta 2 MB</label>
            <input id="evidencia" name="evidencia" type="file" accept="image/jpeg,image/png">
            <p class="nota">La fotografía no se publica: solo la ve un moderador. Evita rostros y placas.</p>
        </details>

        <p id="aviso-formulario" class="aviso aviso-error" role="alert" hidden></p>

        <button type="submit" class="boton boton-grande boton-azul">Enviar para revisión</button>
    </form>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
    <script src="{{ asset('js/reportar.js') }}"></script>
@endpush