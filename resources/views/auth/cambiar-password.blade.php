@extends('layouts.app')

@section('titulo', 'Cambiar contraseña')

@section('contenido')
    <h1>Cambiar contraseña</h1>
    <p class="nota">Usa al menos {{ config('arequipa.password_min') }} caracteres, con mayúsculas, minúsculas, números y símbolos. No reutilices contraseñas de otros sitios.</p>

    <form method="POST" action="{{ route('cuenta.password.update') }}">
        @csrf
        @method('PUT')

        <label for="password_actual">Contraseña actual</label>
        <input id="password_actual" name="password_actual" type="password" required autocomplete="current-password">

        <label for="password">Nueva contraseña</label>
        <input id="password" name="password" type="password" minlength="{{ config('arequipa.password_min') }}" required autocomplete="new-password">

        <label for="password_confirmation">Repite la nueva contraseña</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">

        <button type="submit" class="boton boton-azul">Guardar contraseña</button>
    </form>
@endsection
