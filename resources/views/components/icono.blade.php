@props(['nombre'])
{{-- Íconos propios en SVG (sin librerías externas ni estilos en línea, compatibles con la CSP). --}}
<svg {{ $attributes->merge(['class' => 'icono']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@switch($nombre)
    @case('llama')
        <path d="M12 3c.8 3.2 5 5.4 5 10.2A5 5 0 0 1 7 13.4c0-2.3 1.1-3.8 2.4-4.8.1 1.9 1 3 2.3 3.3C11.1 9 11.1 6 12 3z"/>
        @break
    @case('auto')
        <path d="M4 15.5V12l2-5h12l2 5v3.5"/><path d="M3 12h18v4.5a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/><path d="M6 17.5V20M18 17.5V20"/><circle cx="7" cy="14.5" r=".6"/><circle cx="17" cy="14.5" r=".6"/>
        @break
    @case('casa')
        <path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 9.5V20h13V9.5"/><path d="M10 20v-5.5h4V20"/>
        @break
    @case('corazon')
        <path d="M12 20s-7.5-4.6-7.5-10.2A4.2 4.2 0 0 1 12 7.3a4.2 4.2 0 0 1 7.5 2.5C19.5 15.4 12 20 12 20z"/>
        @break
    @case('cruz')
        <path d="M9.5 3.5h5v6h6v5h-6v6h-5v-6h-6v-5h6z"/>
        @break
    @case('escudo')
        <path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.3 7.5 9.5 4.3-1.2 7.5-4.9 7.5-9.5V6z"/>
        @break
    @case('pin')
        <path d="M12 21s-6.5-5.9-6.5-11.5a6.5 6.5 0 0 1 13 0C18.5 15.1 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.4"/>
        @break
    @case('megafono')
        <path d="M4 10v4h3l8 4.5v-13L7 10z"/><path d="M18.5 9.5a3.5 3.5 0 0 1 0 5"/><path d="M7 14l1.2 5h2.3"/>
        @break
    @case('telefono')
        <path d="M5.2 3.5h3.2l1.8 4.6-2.3 1.5a11.5 11.5 0 0 0 6.5 6.5l1.5-2.3 4.6 1.8v3.2a1.7 1.7 0 0 1-1.8 1.7C10.6 20 4 13.4 3.5 5.3a1.7 1.7 0 0 1 1.7-1.8z"/>
        @break
    @case('ubicacion')
        <circle cx="12" cy="12" r="4"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3"/>
        @break
    @case('ayuda')
        <circle cx="12" cy="12" r="9"/><path d="M9.6 9.3a2.5 2.5 0 1 1 3.4 2.3c-.6.3-1 .8-1 1.5v.4"/><path d="M12 16.8v.1"/>
        @break
    @case('flecha')
        <path d="m9 5.5 6.5 6.5L9 18.5"/>
        @break
    @case('misti')
        <path d="M2.5 19.5 9.6 7.8a1 1 0 0 1 1.7 0L14 12.2l1.3-1.9a1 1 0 0 1 1.7 0l4.5 9.2z"/><path d="m7.8 10.8 1.7 1.2 1.6-1.4 1.4 1.1"/>
        @break
    @default
        <path d="M12 4 2.8 19.5h18.4z"/><path d="M12 10v4.2M12 17v.1"/>
@endswitch
</svg>
