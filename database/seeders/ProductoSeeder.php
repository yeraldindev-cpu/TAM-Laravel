<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Subcategoria;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categoria = Categoria::query()->where('descripcion', 'Computadoras')->first();
        $subcategoria = $categoria
            ? Subcategoria::query()->where('categoria_id', $categoria->id)->first()
            : null;

        if (! $subcategoria) {
            $categoria = Categoria::query()->firstOrCreate(['descripcion' => 'Computadoras']);
            $subcategoria = Subcategoria::query()->firstOrCreate([
                'categoria_id' => $categoria->id,
                'descripcion' => 'Laptops',
            ]);
        }

        $productos = [
            [
                'nombre' => 'Lenovo ThinkPad X1 Carbon',
                'descripcion' => 'Portátil ultraligero con excelente autonomía y rendimiento para trabajo diario.',
                'precio' => 7999000,
                'costo' => 6200000,
                'stock' => 12,
                'caracteristicas_tecnicas' => json_encode([
                    'procesador' => 'Intel Core i7',
                    'ram' => '16 GB',
                    'almacenamiento' => '512 GB SSD',
                    'pantalla' => '14" 2.8K',
                ]),
                'imagen' => 'assets/img/lenovo-thinkpad-x1-carbon.webp',
            ],
            [
                'nombre' => 'Samsung Galaxy Book4',
                'descripcion' => 'Laptop moderna con diseño elegante y gran rendimiento para estudio y productividad.',
                'precio' => 5899000,
                'costo' => 4400000,
                'stock' => 8,
                'caracteristicas_tecnicas' => json_encode([
                    'procesador' => 'Intel Core Ultra 5',
                    'ram' => '16 GB',
                    'almacenamiento' => '512 GB SSD',
                    'pantalla' => '15.6" Full HD',
                ]),
                'imagen' => 'assets/img/samsung-galaxy-book4.webp',
            ],
            [
                'nombre' => 'Acer Swift Go 14',
                'descripcion' => 'Equipo portátil ligero con excelente relación calidad-precio.',
                'precio' => 4599000,
                'costo' => 3400000,
                'stock' => 15,
                'caracteristicas_tecnicas' => json_encode([
                    'procesador' => 'Intel Core Ultra 7',
                    'ram' => '16 GB',
                    'almacenamiento' => '1 TB SSD',
                    'pantalla' => '14" OLED',
                ]),
                'imagen' => 'assets/img/acer-swift-go-14.webp',
            ],
        ];

        foreach ($productos as $producto) {
            Producto::create(array_merge($producto, ['subcategoria_id' => $subcategoria->id]));
        }
    }
}
