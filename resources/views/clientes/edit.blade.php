
@extends('layouts.app')

@section('titulo', 'Editar cliente | LETRAS & MÁS')

@section('contenido')

<div class="formulario-panel">

    <div class="formulario-encabezado">
        <span class="etiqueta-seccion">ADMINISTRACIÓN / CLIENTES</span>
        <h2>Editar cliente</h2>
        <p>Actualiza la información de {{ $cliente->nombres }} {{ $cliente->apellidos }}.</p>
    </div>

    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="formulario-grid">

            <div class="campo-formulario">
                <label for="dni">DNI *</label>
                <input
                    type="text"
                    id="dni"
                    name="dni"
                    value="{{ old('dni', $cliente->dni) }}"
                    maxlength="8"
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
                    value="{{ old('nombres', $cliente->nombres) }}"
                    maxlength="80"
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
                    value="{{ old('apellidos', $cliente->apellidos) }}"
                    maxlength="80"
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
                    value="{{ old('telefono', $cliente->telefono) }}"
                    maxlength="9"
                    placeholder="987654321"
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
                    value="{{ old('direccion', $cliente->direccion) }}"
                    maxlength="255"
                    placeholder="Dirección del cliente"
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
                            @selected(old('user_id', $cliente->user_id) == $cuenta->id)
                        >
                            {{ $cuenta->name }} - {{ $cuenta->email }}
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                    <small class="error-campo">{{ $message }}</small>
                @enderror

                <small class="ayuda-campo">
                    Selecciona una cuenta existente con rol cliente.
                </small>
            </div>

        </div>

        <div class="formulario-acciones">
            <a href="{{ route('clientes.show', $cliente) }}" class="boton-secundario">
                Cancelar
            </a>

            <button type="submit" class="boton-principal">
                Guardar cambios
            </button>
        </div>

    </form>

</div>

@endsection
