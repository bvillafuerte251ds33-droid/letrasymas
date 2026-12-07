
@extends('layouts.app')

@section('titulo', 'Registrar cliente | LETRAS & MÁS')

@section('contenido')

<div class="formulario-panel">

    <div class="formulario-encabezado">
        <span class="etiqueta-seccion">ADMINISTRACIÓN</span>
        <h2>Registrar nuevo cliente</h2>
        <p>Completa los datos para incorporar un cliente a LETRAS & MÁS.</p>
    </div>

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf

        <div class="formulario-grid">

            <div class="campo-formulario">
                <label for="dni">DNI *</label>
                <input
                    type="text"
                    id="dni"
                    name="dni"
                    value="{{ old('dni') }}"
                    maxlength="8"
                    placeholder="Ejemplo: 12345678"
                    required
                >
                @error('dni')
                    <small class="error-campo">{{ $message }}</small>
                @enderror
            </div>

            <div class="campo-formulario">
                <label for="nombres">Nombres *</label>
                <input
                    type="text"
                    id="nombres"
                    name="nombres"
                    value="{{ old('nombres') }}"
                    maxlength="80"
                    placeholder="Ingrese los nombres"
                    required
                >
                @error('nombres')
                    <small class="error-campo">{{ $message }}</small>
                @enderror
            </div>

            <div class="campo-formulario">
                <label for="apellidos">Apellidos *</label>
                <input
                    type="text"
                    id="apellidos"
                    name="apellidos"
                    value="{{ old('apellidos') }}"
                    maxlength="80"
                    placeholder="Ingrese los apellidos"
                    required
                >
                @error('apellidos')
                    <small class="error-campo">{{ $message }}</small>
                @enderror
            </div>

            <div class="campo-formulario">
                <label for="telefono">Celular</label>
                <input
                    type="text"
                    id="telefono"
                    name="telefono"
                    value="{{ old('telefono') }}"
                    maxlength="9"
                    placeholder="Ejemplo: 987654321"
                >
                @error('telefono')
                    <small class="error-campo">{{ $message }}</small>
                @enderror
            </div>

            <div class="campo-formulario campo-completo">
                <label for="direccion">Dirección</label>
                <input
                    type="text"
                    id="direccion"
                    name="direccion"
                    value="{{ old('direccion') }}"
                    maxlength="255"
                    placeholder="Ingrese la dirección del cliente"
                >
                @error('direccion')
                    <small class="error-campo">{{ $message }}</small>
                @enderror
            </div>

            <div class="campo-formulario campo-completo">
                <label for="user_id">Cuenta de usuario</label>
                <select id="user_id" name="user_id">
                    <option value="">Sin cuenta vinculada</option>

                    @foreach ($cuentas as $cuenta)
                        <option
                            value="{{ $cuenta->id }}"
                            @selected(old('user_id') == $cuenta->id)
                        >
                            {{ $cuenta->name }} - {{ $cuenta->email }}
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                    <small class="error-campo">{{ $message }}</small>
                @enderror

                <small class="ayuda-campo">
                    Puedes vincular una cuenta existente con rol cliente.
                </small>
            </div>

        </div>

        <div class="formulario-acciones">
            <a href="{{ route('clientes.index') }}" class="boton-secundario">
                Cancelar
            </a>

            <button type="submit" class="boton-principal">
                Registrar cliente
            </button>
        </div>

    </form>

</div>

@endsection
