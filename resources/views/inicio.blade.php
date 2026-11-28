@extends('layouts.app')

@section('titulo', 'Arequipa Segura')

@section('contenido')
    @if ($rapidos->isNotEmpty())
        {{-- Lo primero que se ve: llamar con un toque. El número va grande porque
             muchas personas reconocen el 116 o el 105 antes que el nombre del servicio. --}}
        <section id="tour-llamada" class="peligro" aria-labelledby="titulo-peligro">
            <h1 id="titulo-peligro">¿Estás en peligro ahora?</h1>
            <p class="bajada">Toca un botón: tu teléfono marca el número y tú confirmas la llamada.</p>

            <div class="marcador">
                @foreach ($rapidos as $rapido)
                    @php($apariencia = \App\Support\Apariencia::situacion($rapido['situacion']))
                    <a class="tecla tono-{{ $apariencia['tono'] }}" href="tel:{{ $rapido['contacto']->telefono }}">
                        <span class="tecla-cabeza">
                            <span class="tecla-situacion">{{ $etiquetas[$rapido['situacion']] }}</span>
                            <x-icono :nombre="$apariencia['icono']" class="tecla-icono" />
                        </span>
                        <span class="tecla-numero">{{ $rapido['contacto']->telefono }}</span>
                        {{-- Nombre corto del servicio, sin lo que va entre paréntesis. --}}
                        <span class="tecla-servicio">{{ \Illuminate\Support\Str::before($rapido['contacto']->servicio, ' (') }}</span>
                    </a>
                @endforeach
            </div>

            <a id="tour-ayuda" class="enlace-mas" href="{{ route('emergencias') }}">
                Más números y botón SOS
                <x-icono nombre="flecha" />
            </a>
        </section>
    @else
        <h1>¿Qué necesitas hacer?</h1>
        <a id="tour-ayuda" class="fila-accion" href="{{ route('emergencias') }}">
            <span class="fila-icono tono-bomberos"><x-icono nombre="telefono" /></span>
            <span class="fila-texto"><strong>Necesito ayuda</strong><span>Números de emergencia y botón SOS</span></span>
            <x-icono nombre="flecha" class="fila-flecha" />
        </a>
    @endif

    <section class="prevenir" aria-labelledby="titulo-prevenir">
        <h2 id="titulo-prevenir">Para prevenir</h2>

        <a id="tour-mapa" class="fila-accion" href="{{ route('mapa') }}">
            <span class="fila-icono"><x-icono nombre="pin" /></span>
            <span class="fila-texto">
                <strong>Ver mapa preventivo</strong>
                <span>Zonas con alertas de los últimos 7 días</span>
            </span>
            <x-icono nombre="flecha" class="fila-flecha" />
        </a>

        <a id="tour-reportar" class="fila-accion" href="{{ route('reportes.create') }}">
            <span class="fila-icono"><x-icono nombre="megafono" /></span>
            <span class="fila-texto">
                <strong>Reportar una situación</strong>
                <span>Sin cuenta y sin datos personales</span>
            </span>
            <x-icono nombre="flecha" class="fila-flecha" />
        </a>
    </section>
@endsection
