<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_registers_user()
    {
        config(['services.recaptcha.enabled' => false]);

        $ts = time();
        // Ensure a role exists for rol_id = 2 (seeding minimal data for test)
        DB::table('roles')->insert([
            'id' => 2,
            'nombre' => 'Usuario',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $email = "test{$ts}@example.com";
        $username = "user{$ts}";
        $ident = "id{$ts}";

        $response = $this->post(route('register.post'), [
            'nombre_completo' => 'Test User',
            'tipo_documento' => 'CC',
            'identificacion' => $ident,
            'fecha_nacimiento' => '1990-01-01',
            'email' => $email,
            'user_name' => $username,
            'password' => 'Password*123',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('verify'));

        $this->assertDatabaseHas('usuarios', [
            'email' => $email,
            'user_name' => $username,
        ]);
    }

    public function test_register_requires_terms_acceptance()
    {
        config(['services.recaptcha.enabled' => false]);

        DB::table('roles')->insert([
            'id' => 2,
            'nombre' => 'Usuario',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $ts = time();
        $response = $this->from(route('register'))->post(route('register.post'), [
            'nombre_completo' => 'Test User',
            'tipo_documento' => 'CC',
            'identificacion' => "id{$ts}",
            'fecha_nacimiento' => '1990-01-01',
            'email' => "terms{$ts}@example.com",
            'user_name' => "terms_user{$ts}",
            'password' => 'Password*123',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['terms']);
    }
}
