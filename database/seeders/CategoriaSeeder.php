<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = ['Electrónica', 'Computadoras', 'Telefonía', 'Accesorios', 'Ropa', 'Hogar'];
        foreach ($categorias as $cat) {
            Categoria::create(['descripcion' => $cat]);
        }
    }
}
