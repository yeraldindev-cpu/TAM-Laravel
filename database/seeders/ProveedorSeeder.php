<?php

namespace Database\Seeders;

use App\Models\Proveedor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProveedorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $proveedores = [
            ['nombre' => 'Samsung Colombia', 'correo' => 'contacto@samsung-co.com'],
            ['nombre' => 'LG Electronics', 'correo' => 'ventas@lg-co.com'],
            ['nombre' => 'Lenovo Latinoamérica', 'correo' => 'soporte@lenovo-latam.com'],
            ['nombre' => 'Apple Distributor', 'correo' => 'distribucion@apple-dist.com'],
            ['nombre' => 'Dell Colombia', 'correo' => 'comercial@dell-co.com'],
        ];
        foreach ($proveedores as $prov) {
            Proveedor::firstOrCreate(['correo' => $prov['correo']], $prov);
        }
    }
}
