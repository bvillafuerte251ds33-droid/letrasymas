<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        $usuarioCliente = User::where(
            'email',
            'cliente@letrasymas.test'
        )->firstOrFail();

        if (!$usuarioCliente->cliente()->exists()) {
            Cliente::factory()->create([
                'user_id' => $usuarioCliente->id,
            ]);
        }

        $faltantes = max(0, 40 - Cliente::count());

        if ($faltantes > 0) {
            Cliente::factory($faltantes)->create([
                'user_id' => null,
            ]);
        }
    }
}
