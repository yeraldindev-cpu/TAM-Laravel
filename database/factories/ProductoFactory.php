<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Subcategoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'nombre' => $this->faker->words(3, true),
            'descripcion' => $this->faker->sentence(),
            'precio' => $this->faker->randomFloat(2, 1000000, 10000000),
            'costo' => $this->faker->randomFloat(2, 500000, 8000000),
            'stock' => $this->faker->numberBetween(1, 50),
            'caracteristicas_tecnicas' => json_encode([
                'ram' => '16 GB',
                'procesador' => 'Intel Core i7',
            ]),
            'imagen' => null,
            'subcategoria_id' => Subcategoria::factory(),
        ];
    }
}
