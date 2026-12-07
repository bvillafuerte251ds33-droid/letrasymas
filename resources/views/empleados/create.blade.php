
@extends('layouts.app')

@section('titulo', 'Registrar empleado | LETRAS & MÁS')

@section('contenido')

<div class="clientes-panel">

    <div class="clientes-encabezado">
        <div>
            <span class="etiqueta-seccion">ADMINISTRACIÓN / EMPLEADOS</span>
            <h2>Registrar empleado</h2>
            <p>Completa la información del nuevo integrante de la tienda.</p>
        </div>

        <a href="{{ route('empleados.index') }}" class="boton-limpiar">
            ← Volver al listado
        </a>
    </div>

    @if ($errors->any())
        <div class="eliminacion-bloqueada" style="padding:15px; margin-bottom:20px;">
            <strong>Revisa los siguientes errores:</strong>
            <ul style="margin:10px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('empleados.store') }}" method="POST">
        @csrf

        <div class="formulario-busqueda">

            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(230px,1fr)); gap:18px;">

                <div>
                    <label for="dni">DNI *</label>
                    <input
                        type="text"
                        id="dni"
                        name="dni"
                        value="{{ old('dni') }}"
                        maxlength="8"
                        inputmode="numeric"
                        placeholder="Ingrese 8 dígitos"
                        required
                    >
                </div>

                <div>
                    <label for="codigo_empleado">Código de empleado *</label>
                    <input
                        type="text"
                        id="codigo_empleado"
                        name="codigo_empleado"
                        value="{{ old('codigo_empleado') }}"
                        maxlength="6"
                        inputmode="numeric"
                        placeholder="Entre 4 y 6 dígitos"
                        required
                    >
                </div>

                <div>
                    <label for="nombres">Nombres *</label>
                    <input
                        type="text"
                        id="nombres"
                        name="nombres"
                        value="{{ old('nombres') }}"
                        maxlength="80"
                        required
                    >
                </div>

                <div>
                    <label for="apellidos">Apellidos *</label>
                    <input
                        type="text"
                        id="apellidos"
                        name="apellidos"
                        value="{{ old('apellidos') }}"
                        maxlength="80"
                        required
                    >
                </div>

                <div>
                    <label for="cargo">Cargo *</label>
                    <select id="cargo" name="cargo" required>
                        <option value="">Seleccione un cargo</option>

                        @foreach ($cargos as $cargo)
                            <option value="{{ $cargo }}"
                                {{ old('cargo') === $cargo ? 'selected' : '' }}>
                                {{ $cargo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="telefono">Teléfono</label>
                    <input
                        type="text"
                        id="telefono"
                        name="telefono"
                        value="{{ old('telefono') }}"
                        maxlength="9"
                        inputmode="numeric"
                        placeholder="9 dígitos"
                    >
                </div>

                <div style="grid-column:1/-1;">
                    <label for="direccion">Dirección</label>
                    <input
                        type="text"
                        id="direccion"
                        name="direccion"
                        value="{{ old('direccion') }}"
                        maxlength="255"
                        placeholder="Dirección del empleado"
                    >
                </div>

                <div style="grid-column:1/-1;">
                    <label for="user_id">Cuenta de usuario (opcional)</label>
                    <select id="user_id" name="user_id">
                        <option value="">Sin cuenta vinculada</option>

                        @foreach ($cuentas as $cuenta)
                            <option value="{{ $cuenta->id }}"
                                {{ (string) old('user_id') === (string) $cuenta->id ? 'selected' : '' }}>
                                {{ $cuenta->name }} — {{ $cuenta->email }}
                            </option>
                        @endforeach
                    </select>

                    <small>
                        Solo aparecen cuentas con el rol empleado que todavía no están vinculadas.
                    </small>
                </div>

            </div>

        </div>

        <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:25px;">

            <a href="{{ route('empleados.index') }}" class="boton-limpiar">
                Cancelar
            </a>

            <button type="submit" class="boton-registrar">
                Registrar empleado
            </button>

        </div>

    </form>

</div>

@endsection
