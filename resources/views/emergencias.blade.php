@extends('layouts.app')

@section('titulo', 'Emergencias')

@section('contenido')
    <h1>Necesito ayuda</h1>
    <p class="bajada">Cada botón abre el marcador de tu teléfono. La aplicación <strong>no</strong> avisa sola a las autoridades y estos casos no se publican en el mapa.</p>

    @if ($grupos->isEmpty())
        <p class="vacio">Todavía no hay números configurados. Mientras tanto, llama al 105 (Policía) o al 116 (Bomberos).</p>
    @else
        <ul class="lista-ayuda">
            @foreach ($grupos as $situacion => $contactos)
                @php($apariencia = \App\Support\Apariencia::situacion($situacion))
                <li class="ayuda tono-{{ $apariencia['tono'] }}">
                    <div class="ayuda-cabeza">
                        <span class="insignia"><x-icono :nombre="$apariencia['icono']" /></span>
                        <h2>{{ $etiquetas[$situacion] }}</h2>
                    </div>

                    @foreach ($contactos as $contacto)
                        <div class="ayuda-contacto">
                            @if ($contacto->instruccion)
                                <p class="ayuda-instruccion">{{ $contacto->instruccion }}</p>
                            @endif
                            <a class="boton-llamar" href="tel:{{ $contacto->telefono }}">
                                <x-icono nombre="telefono" />
                                <span>Llamar al {{ $contacto->telefono }}</span>
                                <span class="boton-llamar-servicio">{{ $contacto->servicio }}</span>
                            </a>
                        </div>
                    @endforeach
                </li>
            @endforeach
        </ul>
    @endif

    <section class="sos" id="sos" aria-labelledby="titulo-sos">
        <div class="ayuda-cabeza">
            <span class="insignia"><x-icono nombre="ubicacion" /></span>
            <h2 id="titulo-sos">Enviar mi ubicación (SOS)</h2>
        </div>
        <p>Envía <strong>una sola vez</strong> tu ubicación actual a una persona de confianza. No es un seguimiento en tiempo real, y su número se guarda solo en este teléfono.</p>

        <label for="sos-numero">Número de tu contacto de confianza</label>
        <div class="sos-guardar">
            <input id="sos-numero" type="tel" inputmode="tel" placeholder="Ej.: 987654321" autocomplete="off">
            <button type="button" id="sos-guardar" class="boton boton-gris">Guardar</button>
        </div>

        <div class="sos-acciones">
            <button type="button" id="sos-whatsapp" class="boton boton-negro">Enviar por WhatsApp</button>
            <button type="button" id="sos-sms" class="boton boton-negro">Enviar por SMS</button>
        </div>

        <p id="sos-estado" class="nota" aria-live="polite"></p>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/sos.js') }}"></script>
@endpush
