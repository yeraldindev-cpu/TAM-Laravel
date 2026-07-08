<?php

namespace Database\Seeders;

use App\Models\HistorialComparacion;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $comparaciones = [
            [
                'usuario_id' => 1,
                'fecha' => now(),
                'detalle_comparacion' => 'Laptops Premium',
                'producto_id_1' => 14,
                'producto_id_2' => 18,
                'producto_id_3' => 19,
                'producto_id_4' => 20,
            ],
            [
                'usuario_id' => 1,
                'fecha' => now()->subHours(2),
                'detalle_comparacion' => 'Smartphones Premium',
                'producto_id_1' => 40,
                'producto_id_2' => 41,
                'producto_id_3' => 43,
                'producto_id_4' => 44,
            ],
            [
                'usuario_id' => 1,
                'fecha' => now()->subDays(1),
                'detalle_comparacion' => 'Laptops Presupuesto',
                'producto_id_1' => 10,
                'producto_id_2' => 11,
                'producto_id_3' => 12,
                'producto_id_4' => null,
            ],
        ];

        foreach ($comparaciones as $comp) {
            HistorialComparacion::updateOrCreate(
                ['usuario_id' => $comp['usuario_id'], 'detalle_comparacion' => $comp['detalle_comparacion']],
                $comp
            );
        }

        $this->command->info('✅ Datos de prueba creados exitosamente');
    }
}
