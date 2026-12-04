<?php

namespace Database\Seeders;

use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Database\Seeder;
use RuntimeException;

class DetallePedidoSeeder extends Seeder
{
    public function run(): void
    {
        $productosDisponibles = Producto::where('activo', true)
            ->where('stock', '>', 0)
            ->get();

        if ($productosDisponibles->isEmpty()) {
            throw new RuntimeException(
                'No existen productos activos con stock disponible.'
            );
        }

        $pedidos = Pedido::with('detalles')->get();

        foreach ($pedidos as $pedido) {

            if ($pedido->detalles->isEmpty()) {

                $cantidadDetalles = fake()->numberBetween(
                    1,
                    min(3, $productosDisponibles->count())
                );

                $productos = $productosDisponibles
                    ->shuffle()
                    ->take($cantidadDetalles);

                foreach ($productos as $producto) {

                    $cantidad = fake()->numberBetween(
                        1,
                        min(3, (int) $producto->stock)
                    );

                    $precio = (float) $producto->precio;

                    DetallePedido::factory()->create([
                        'pedido_id' => $pedido->id,
                        'producto_id' => $producto->id,
                        'cantidad' => $cantidad,
                        'precio_unitario' => $precio,
                        'subtotal' => round($cantidad * $precio, 2),
                    ]);
                }
            }

            $pedido->update([
                'total' => $pedido->detalles()->sum('subtotal'),
            ]);
        }
    }
}
