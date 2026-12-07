
@extends('layouts.app')

@section('titulo', 'Gestión de empleados | LETRAS & MÁS')

@section('contenido')

<div class="clientes-panel">

    <div class="clientes-encabezado">
        <div>
            <span class="etiqueta-seccion">ADMINISTRACIÓN</span>
            <h2>Gestión de empleados</h2>
            <p>Administra la información y el estado del personal de tu tienda.</p>
        </div>

        <div class="contador-clientes">
            <strong>{{ $empleados->total() }}</strong>
            <span>Empleados encontrados</span>
        </div>
    </div>

    <div class="clientes-herramientas">

        <form method="GET"
              action="{{ route('empleados.index') }}"
              class="formulario-busqueda">

            <label for="buscar">Buscar empleados</label>

            <div class="busqueda-grupo">

                <input
                    type="search"
                    id="buscar"
                    name="buscar"
                    value="{{ $buscar }}"
                    placeholder="DNI, nombres, apellidos o código..."
                >

                <button type="submit" class="boton-dorado">
                    Buscar
                </button>

                <a href="{{ route('empleados.index') }}"
                   class="boton-limpiar">
                    Limpiar
                </a>

            </div>

            <div style="display:flex; gap:12px; flex-wrap:wrap; margin-top:15px;">

                <div>
                    <label for="cargo">Filtrar por cargo</label>
                    <select name="cargo" id="cargo">
                        <option value="">Todos los cargos</option>

                        @foreach ($cargos as $cargo)
                            <option value="{{ $cargo }}"
                                {{ $cargoSeleccionado === $cargo ? 'selected' : '' }}>
                                {{ $cargo }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="estado">Filtrar por estado</label>
                    <select name="estado" id="estado">
                        <option value="activos"
                            {{ $estadoSeleccionado === 'activos' ? 'selected' : '' }}>
                            Activos
                        </option>

                        <option value="inactivos"
                            {{ $estadoSeleccionado === 'inactivos' ? 'selected' : '' }}>
                            Inactivos
                        </option>

                        <option value="todos"
                            {{ $estadoSeleccionado === 'todos' ? 'selected' : '' }}>
                            Todos
                        </option>
                    </select>
                </div>

                <div style="align-self:end;">
                    <button type="submit" class="boton-dorado">
                        Aplicar filtros
                    </button>
                </div>

            </div>

        </form>

        <a href="{{ route('empleados.create') }}"
           class="boton-registrar">
            <span>+</span> Registrar empleado
        </a>

    </div>

    <div class="tabla-contenedor">

        <table class="tabla-clientes">

            <thead>
                <tr>
                    <th>Código</th>
                    <th>DNI</th>
                    <th>Apellidos y nombres</th>
                    <th>Cargo</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($empleados as $empleado)

                    <tr>

                        <td class="dni-cliente">
                            {{ $empleado->codigo_empleado }}
                        </td>

                        <td>
                            {{ $empleado->dni }}
                        </td>

                        <td class="nombre-cliente">
                            {{ $empleado->apellidos }}, {{ $empleado->nombres }}
                        </td>

                        <td>
                            {{ $empleado->cargo }}
                        </td>

                        <td>
                            {{ $empleado->telefono ?? '—' }}
                        </td>

                        <td>
                            @if ($empleado->activo)
                                <span class="etiqueta-pedidos">Activo</span>
                            @else
                                <span class="eliminacion-bloqueada">Inactivo</span>
                            @endif
                        </td>

                        <td>
                            <div class="acciones-cliente">

                                <a href="{{ route('empleados.show', $empleado) }}"
                                   class="enlace-ficha">
                                    Ver ficha →
                                </a>

                                <a href="{{ route('empleados.edit', $empleado) }}"
                                   class="enlace-ficha">
                                    Editar
                                </a>

                                <form action="{{ route('empleados.estado', $empleado) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Deseas {{ $empleado->activo ? 'desactivar' : 'activar' }} a este empleado?');">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="boton-dorado">
                                        {{ $empleado->activo ? 'Desactivar' : 'Activar' }}
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="sin-resultados">
                            No se encontraron empleados con esos criterios.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pie-tabla">

        <p class="total-resultados">
            Mostrando {{ $empleados->firstItem() ?? 0 }}
            a {{ $empleados->lastItem() ?? 0 }}
            de {{ $empleados->total() }} empleados
        </p>

        {{ $empleados->links('vendor.pagination.letras') }}

    </div>

</div>

@endsection
