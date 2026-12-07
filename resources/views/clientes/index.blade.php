
@extends('layouts.app')

@section('titulo', 'Gestión de clientes | LETRAS & MÁS')

@section('contenido')

<div class="clientes-panel">

    <div class="clientes-encabezado">
        <div>
            <span class="etiqueta-seccion">ADMINISTRACIÓN</span>
            <h2>Gestión de clientes</h2>
            <p>Administra la información de los clientes de tu tienda.</p>
        </div>

        <div class="contador-clientes">
            <strong>{{ $clientes->total() }}</strong>
            <span>Clientes registrados</span>
        </div>
    </div>

    <div class="clientes-herramientas">

        <form method="GET"
              action="{{ route('clientes.index') }}"
              class="formulario-busqueda">

            <label for="buscar">Buscar clientes</label>

            <div class="busqueda-grupo">

                <input
                    type="search"
                    id="buscar"
                    name="buscar"
                    value="{{ $buscar }}"
                    placeholder="DNI, nombres o apellidos..."
                >

                <button type="submit" class="boton-dorado">
                    Buscar
                </button>

                <a href="{{ route('clientes.index') }}"
                   class="boton-limpiar">
                    Limpiar
                </a>

            </div>

        </form>

        <a href="{{ route('clientes.create') }}"
           class="boton-registrar">
            <span>+</span> Registrar cliente
        </a>

    </div>

    <div class="tabla-contenedor">

        <table class="tabla-clientes">

            <thead>
                <tr>
                    <th>DNI</th>
                    <th>Apellidos y nombres</th>
                    <th>Teléfono</th>
                    <th>Pedidos</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($clientes as $cliente)

                    <tr>

                        <td class="dni-cliente">
                            {{ $cliente->dni }}
                        </td>

                        <td class="nombre-cliente">
                            {{ $cliente->apellidos }}, {{ $cliente->nombres }}
                        </td>

                        <td>
                            {{ $cliente->telefono ?? '—' }}
                        </td>

                        <td>
                            <span class="etiqueta-pedidos">
                                {{ $cliente->pedidos_count }}
                                {{ $cliente->pedidos_count === 1 ? 'pedido' : 'pedidos' }}
                            </span>
                        </td>

                        <td>
                            <div class="acciones-cliente">

                                <a href="{{ route('clientes.show', $cliente) }}"
                                   class="enlace-ficha">
                                    Ver ficha →
                                </a>

                                @if ($cliente->pedidos_count == 0)

                                    <form action="{{ route('clientes.destroy', $cliente) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Estás seguro de eliminar este cliente? Esta acción no se puede deshacer.');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="boton-eliminar">
                                            Eliminar
                                        </button>

                                    </form>

                                @else

                                    <span class="eliminacion-bloqueada"
                                          title="Este cliente tiene pedidos registrados">
                                        Con pedidos
                                    </span>

                                @endif

                            </div>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="sin-resultados">
                            No se encontraron clientes.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pie-tabla">

        <p class="total-resultados">
            Mostrando {{ $clientes->firstItem() ?? 0 }}
            a {{ $clientes->lastItem() ?? 0 }}
            de {{ $clientes->total() }} clientes
        </p>

        {{ $clientes->links('vendor.pagination.letras') }}

    </div>

</div>

@endsection
