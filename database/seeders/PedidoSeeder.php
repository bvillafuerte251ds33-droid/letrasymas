<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Pedido;
use Illuminate\Database\Seeder;
use RuntimeException;

class PedidoSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = Cliente::pluck('id');

        if ($clientes->isEmpty()) {
            throw new RuntimeException(
                'No existen clientes. Ejecuta primero ClienteSeeder.'
            );
        }

        $faltantes = max(0, 80 - Pedido::count());

        for ($i = 0; $i < $faltantes; $i++) {
            Pedido::factory()->create([
                'cliente_id' => $clientes->random(),
                'total' => 0,
            ]);
        }
    }
}
