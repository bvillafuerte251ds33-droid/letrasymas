<?php

namespace Database\Factories;

use App\Models\Empleado;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Empleado>
 */
class EmpleadoFactory extends Factory
{
    protected $model = Empleado::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'dni' => fake()->unique()->numerify('########'),
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName(),
            'codigo_empleado' => fake()->unique()->numerify('######'),
            'cargo' => fake()->randomElement(Empleado::CARGOS),
            'telefono' => '9' . fake()->numerify('########'),
            'direccion' => fake()->address(),
            'activo' => true,
        ];
    }
}