
@extends('layouts.app')

@section('titulo', 'Ficha del cliente | LETRAS & MÁS')

@section('contenido')

<div class="ficha-panel">

    <div class="ficha-encabezado">
        <div>
            <span class="etiqueta-seccion">ADMINISTRACIÓN / CLIENTES</span>
            <h2>Ficha del cliente</h2>
            <p>Información personal y actividad del cliente.</p>
        </div>

        <div class="ficha-acciones">
            <a href="{{ route('clientes.index') }}" class="boton-secundario">
                Volver
            </a>

            <a href="{{ route('clientes.edit', $cliente) }}" class="boton-principal">
                Editar cliente
            </a>
        </div>
    </div>

    <section class="ficha-datos">

        <div class="ficha-identidad">
            <div class="avatar-cliente">
                {{ strtoupper(substr($cliente->nombres, 0, 1)) }}{{ strtoupper(substr($cliente->apellidos, 0, 1)) }}
            </div>

            <div>
                <h3>{{ $cliente->nombres }} {{ $cliente->apellidos }}</h3>
                <span>Cliente de LETRAS & MÁS</span>
            </div>
        </div>

        <div class="datos-grid">

            <div class="dato-item">
                <span>DNI</span>
                <strong>{{ $cliente->dni }}</strong>
            </div>

            <div class="dato-item">
                <span>Teléfono</span>
                <strong>{{ $cliente->telefono ?? 'No registrado' }}</strong>
            </div>

            <div class="dato-item">
                <span>Dirección</span>
                <strong>{{ $cliente->direccion ?? 'No registrada' }}</strong>
            </div>

            <div class="dato-item">
                <span>Cuenta de usuario</span>
                <strong>{{ $cliente->user?->email ?? 'Sin cuenta vinculada' }}</strong>
            </div>

        </div>

    </section>

    <section class="ficha-pedidos">

        <div class="pedidos-encabezado">
            <div>
                <span class="etiqueta-seccion">HISTORIAL</span>
                <h3>Últimos pedidos</h3>
            </div>

            <span class="contador-pedidos">
                {{ $cliente->pedidos()->count() }} pedidos
            </span>
        </div>

        <div class="tabla-contenedor">
            <table class="tabla-clientes">

                <thead>
                    <tr>
                        <th>N.º</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pedidos as $pedido)
                        <tr>
                            <td>#{{ $pedido->id }}</td>

                            <td>
                                {{ $pedido->fecha_pedido
                                    ? \Illuminate\Support\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y')
                                    : '—' }}
                            </td>

                            <td>
                                <span class="etiqueta-pedidos">
                                    {{ ucfirst($pedido->estado ?? 'Sin estado') }}
                                </span>
                            </td>

                            <td>
                                S/ {{ number_format((float) $pedido->total, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="sin-resultados">
                                Este cliente todavía no tiene pedidos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </section>

</div>

@endsection
