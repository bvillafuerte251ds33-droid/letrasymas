<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $productos = [
            // Útiles escolares
            [
                'nombre' => 'Cuaderno universitario',
                'descripcion' => 'Cuaderno de 100 hojas cuadriculadas.',
                'categoria' => 'utiles_escolares',
                'precio' => 8.50,
                'stock' => 50,
            ],
            [
                'nombre' => 'Lapiceros azules',
                'descripcion' => 'Paquete de lapiceros de tinta azul.',
                'categoria' => 'utiles_escolares',
                'precio' => 5.00,
                'stock' => 40,
            ],
            [
                'nombre' => 'Colores x12',
                'descripcion' => 'Caja de lápices de colores.',
                'categoria' => 'utiles_escolares',
                'precio' => 12.00,
                'stock' => 30,
            ],
            [
                'nombre' => 'Mochila escolar',
                'descripcion' => 'Mochila para estudiantes.',
                'categoria' => 'utiles_escolares',
                'precio' => 65.00,
                'stock' => 15,
            ],
            [
                'nombre' => 'Regla de 30 cm',
                'descripcion' => 'Regla escolar de plástico.',
                'categoria' => 'utiles_escolares',
                'precio' => 3.00,
                'stock' => 60,
            ],

            // Peluches
            [
                'nombre' => 'Peluche de oso',
                'descripcion' => 'Oso de peluche suave.',
                'categoria' => 'peluches',
                'precio' => 45.00,
                'stock' => 12,
            ],
            [
                'nombre' => 'Peluche de conejo',
                'descripcion' => 'Conejo de peluche decorativo.',
                'categoria' => 'peluches',
                'precio' => 38.00,
                'stock' => 10,
            ],
            [
                'nombre' => 'Peluche de panda',
                'descripcion' => 'Panda de peluche mediano.',
                'categoria' => 'peluches',
                'precio' => 55.00,
                'stock' => 8,
            ],
            [
                'nombre' => 'Peluche de gato',
                'descripcion' => 'Gatito de peluche.',
                'categoria' => 'peluches',
                'precio' => 32.00,
                'stock' => 14,
            ],
            [
                'nombre' => 'Peluche de unicornio',
                'descripcion' => 'Unicornio de peluche colorido.',
                'categoria' => 'peluches',
                'precio' => 48.00,
                'stock' => 9,
            ],

            // Sandalias
            [
                'nombre' => 'Sandalias infantiles',
                'descripcion' => 'Sandalias cómodas para niños.',
                'categoria' => 'sandalias',
                'precio' => 25.00,
                'stock' => 20,
            ],
            [
                'nombre' => 'Sandalias casuales',
                'descripcion' => 'Sandalias para uso diario.',
                'categoria' => 'sandalias',
                'precio' => 35.00,
                'stock' => 18,
            ],
            [
                'nombre' => 'Sandalias playeras',
                'descripcion' => 'Sandalias ligeras para verano.',
                'categoria' => 'sandalias',
                'precio' => 28.00,
                'stock' => 25,
            ],
            [
                'nombre' => 'Sandalias de niña',
                'descripcion' => 'Sandalias infantiles decoradas.',
                'categoria' => 'sandalias',
                'precio' => 30.00,
                'stock' => 16,
            ],
            [
                'nombre' => 'Sandalias de hombre',
                'descripcion' => 'Sandalias cómodas para uso diario.',
                'categoria' => 'sandalias',
                'precio' => 42.00,
                'stock' => 12,
            ],
        ];

        foreach ($productos as $datos) {
            if (!Producto::where('nombre', $datos['nombre'])->exists()) {
                Producto::factory()->create([
                    ...$datos,
                    'imagen' => null,
                    'activo' => true,
                ]);
            }
        }
    }
}
