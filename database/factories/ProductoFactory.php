<?php

namespace Database\Factories;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Cuaderno universitario',
                'Lapicero azul',
                'Mochila escolar',
                'Colores x12',
                'Peluche de oso',
                'Peluche de conejo',
                'Sandalias casuales',
                'Sandalias infantiles',
            ]),
            'descripcion' => fake()->sentence(),
            'categoria' => fake()->randomElement([
                'utiles_escolares',
                'peluches',
                'sandalias',
            ]),
            'precio' => fake()->randomFloat(2, 2, 250),
            'stock' => fake()->numberBetween(0, 100),
            'imagen' => null,
            'activo' => fake()->boolean(90),
        ];
    }
}
