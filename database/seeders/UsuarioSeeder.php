<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['identificacion' => '1234567890'],
            [
                'nombre_completo' => 'Admin TAM',
                'tipo_documento' => 'CC',
                'fecha_nacimiento' => '1990-01-01',
                'email' => 'admin@tam.local',
                'password' => bcrypt('password123'),
                'verificado' => true,
                'user_name' => 'admin',
                'rol_id' => 1,
                'estado' => 1,
            ]
        );

        User::updateOrCreate(
            ['identificacion' => '9876543210'],
            [
                'nombre_completo' => 'Usuario Prueba',
                'tipo_documento' => 'CC',
                'fecha_nacimiento' => '1995-05-15',
                'email' => 'cliente@tam.local',
                'password' => bcrypt('password123'),
                'verificado' => true,
                'user_name' => 'cliente',
                'rol_id' => 2,
                'estado' => 1,
            ]
        );
    }
}
