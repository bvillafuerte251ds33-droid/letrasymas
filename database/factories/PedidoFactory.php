<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pedido>
 */
class PedidoFactory extends Factory
{
    protected $model = Pedido::class;

    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),

            'fecha_pedido' => fake()->dateTimeBetween('-30 days', 'now'),

            'total' => fake()->randomFloat(2, 10, 500),

            'estado' => fake()->randomElement([
                'pendiente',
                'pagado',
                'preparando',
                'enviado',
                'entregado',
                'cancelado',
            ]),

            'metodo_pago' => fake()->randomElement([
                'efectivo',
                'transferencia',
                'tarjeta',
                'Yape',
                'Plin',
            ]),

            'direccion_entrega' => fake()->streetAddress() . ', Cusco, Perú',
        ];
    }
}
