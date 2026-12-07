
@extends('layouts.app')

@section('titulo', 'Ficha del empleado | LETRAS & MÁS')

@section('contenido')

<div class="clientes-panel">

    <div class="clientes-encabezado">
        <div>
            <span class="etiqueta-seccion">ADMINISTRACIÓN / EMPLEADOS</span>
            <h2>Ficha del empleado</h2>
            <p>Información personal y laboral del integrante de la tienda.</p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('empleados.index') }}" class="boton-limpiar">
                ← Volver
            </a>

            <a href="{{ route('empleados.edit', $empleado) }}" class="boton-registrar">
                Editar empleado
            </a>
        </div>
    </div>

    <div style="padding:25px; border:1px solid rgba(180,145,75,.3); border-radius:12px;">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap; margin-bottom:25px;">

            <div>
                <span class="etiqueta-seccion">CÓDIGO DE EMPLEADO</span>
                <h2 style="margin-top:8px;">
                    {{ $empleado->codigo_empleado }}
                </h2>
            </div>

            @if ($empleado->activo)
                <span class="etiqueta-pedidos">EMPLEADO ACTIVO</span>
            @else
                <span class="eliminacion-bloqueada">EMPLEADO INACTIVO</span>
            @endif

        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:22px;">

            <div>
                <small>DNI</small>
                <h3>{{ $empleado->dni }}</h3>
            </div>

            <div>
                <small>Nombres</small>
                <h3>{{ $empleado->nombres }}</h3>
            </div>

            <div>
                <small>Apellidos</small>
                <h3>{{ $empleado->apellidos }}</h3>
            </div>

            <div>
                <small>Cargo</small>
                <h3>{{ $empleado->cargo }}</h3>
            </div>

            <div>
                <small>Teléfono</small>
                <h3>{{ $empleado->telefono ?? 'No registrado' }}</h3>
            </div>

            <div>
                <small>Dirección</small>
                <h3>{{ $empleado->direccion ?? 'No registrada' }}</h3>
            </div>

            <div style="grid-column:1/-1;">
                <small>Cuenta de usuario vinculada</small>

                @if ($empleado->user)
                    <h3>{{ $empleado->user->name }}</h3>
                    <p>{{ $empleado->user->email }}</p>
                @else
                    <h3>Sin cuenta vinculada</h3>
                @endif
            </div>

            <div>
                <small>Fecha de registro</small>
                <h3>{{ $empleado->created_at->format('d/m/Y H:i') }}</h3>
            </div>

            <div>
                <small>Última actualización</small>
                <h3>{{ $empleado->updated_at->format('d/m/Y H:i') }}</h3>
            </div>

        </div>

    </div>

    <div style="display:flex; justify-content:flex-end; margin-top:22px;">

        <form action="{{ route('empleados.estado', $empleado) }}"
              method="POST"
              onsubmit="return confirm('¿Deseas {{ $empleado->activo ? 'desactivar' : 'activar' }} a este empleado?');">

            @csrf
            @method('PATCH')

            <button type="submit" class="boton-dorado">
                {{ $empleado->activo ? 'Desactivar empleado' : 'Activar empleado' }}
            </button>

        </form>

    </div>

</div>

@endsection
