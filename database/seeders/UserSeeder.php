<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@letrasymas.test'],
            [
                'name' => 'Administrador LETRAS & MÁS',
                'password' => 'password123',
                'rol' => 'administrador',
            ]
        );

        User::firstOrCreate(
            ['email' => 'empleado@letrasymas.test'],
            [
                'name' => 'Empleado LETRAS & MÁS',
                'password' => 'password123',
                'rol' => 'empleado',
            ]
        );

        User::firstOrCreate(
            ['email' => 'cliente@letrasymas.test'],
            [
                'name' => 'Cliente LETRAS & MÁS',
                'password' => 'password123',
                'rol' => 'cliente',
            ]
        );
    }
}
