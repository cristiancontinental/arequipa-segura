<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Arequipa Segura')</title>
    <link rel="preload" href="{{ asset('fonts/AtkinsonHyperlegibleNext.woff') }}" as="font" type="font/woff" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('estilos')
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <header class="cabecera">
        <div class="cabecera-fila">
            <a class="marca" href="{{ route('inicio') }}">
                <x-icono nombre="misti" class="marca-icono" />
                <span>Arequipa Segura</span>
            </a>
            <button type="button" id="btn-iniciar-tour" class="boton-guia" aria-label="Abrir la guía de esta pantalla">
                <x-icono nombre="ayuda" />
                <span>Guía</span>
            </button>
        </div>
        <nav class="navegacion" aria-label="Principal">
            <a href="{{ route('mapa') }}" @if (request()->routeIs('mapa')) aria-current="page" @endif>Mapa</a>
            <a href="{{ route('reportes.create') }}" @if (request()->routeIs('reportes.create')) aria-current="page" @endif>Reportar</a>
            <a href="{{ route('emergencias') }}" @if (request()->routeIs('emergencias')) aria-current="page" @endif>Emergencias</a>
            @auth
                <a href="{{ route('panel.reportes.index') }}" @if (request()->routeIs('panel.*')) aria-current="page" @endif>Moderación</a>
                @if (auth()->user()->esAdministrador())
                    <a href="{{ route('admin.categorias.index') }}" @if (request()->routeIs('admin.categorias.*')) aria-current="page" @endif>Categorías</a>
                    <a href="{{ route('admin.contactos.index') }}" @if (request()->routeIs('admin.contactos.*')) aria-current="page" @endif>Contactos</a>
                    <a href="{{ route('admin.usuarios.index') }}" @if (request()->routeIs('admin.usuarios.*')) aria-current="page" @endif>Usuarios</a>
                @endif
                <a href="{{ route('cuenta.password.edit') }}" @if (request()->routeIs('cuenta.*')) aria-current="page" @endif>Mi contraseña</a>
                <form method="POST" action="{{ route('logout') }}" class="en-linea">
                    @csrf
                    <button type="submit" class="enlace">Salir</button>
                </form>
            @endauth
        </nav>
    </header>

    <main id="contenido" class="contenedor">
        @if (session('status'))
            <div class="aviso aviso-ok" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="aviso aviso-error" role="alert">
                <strong>Revisa lo siguiente:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="pie">
        <p>Arequipa Segura complementa a la Policía Nacional, los Bomberos y las demás instituciones de emergencia; no las reemplaza.</p>
    </footer>

    @stack('scripts')

    <div id="tour-overlay" class="tour-overlay" hidden>
        <div class="tour-tarjeta" role="dialog" aria-modal="true" aria-labelledby="tour-titulo">
            <button type="button" id="tour-cerrar" class="tour-cerrar" aria-label="Cerrar guía">&times;</button>
            <span id="tour-contador" class="tour-contador">1 / 4</span>
            <h3 id="tour-titulo"></h3>
            <p id="tour-texto"></p>
            <div class="tour-controles">
                <button type="button" id="tour-anterior" class="boton">Anterior</button>
                <button type="button" id="tour-siguiente" class="boton boton-azul">Siguiente</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/confirmar.js') }}" defer></script>
    <script src="{{ asset('js/mostrar-password.js') }}" defer></script>
    <script src="{{ asset('js/tour.js') }}" defer></script>
</body>
</html>
