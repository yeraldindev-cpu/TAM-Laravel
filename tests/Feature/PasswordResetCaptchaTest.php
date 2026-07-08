<?php

namespace Tests\Feature;

use App\Models\PasswordReset;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordResetCaptchaTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_reset_request_requires_recaptcha_token_when_enabled_even_locally(): void
    {
        config([
            'services.recaptcha.enabled' => true,
            'services.recaptcha.site_key' => 'local-test-site-key',
            'services.recaptcha.secret_key' => 'local-test-secret-key',
        ]);

        $role = Role::create(['nombre' => 'Cliente']);

        $user = User::create([
            'nombre_completo' => 'Usuario Recuperacion',
            'tipo_documento' => 'CC',
            'identificacion' => '1099000011',
            'fecha_nacimiento' => '1990-01-01',
            'email' => 'recovery@example.com',
            'password' => Hash::make('Password*123'),
            'verificado' => true,
            'token_verificacion' => null,
            'user_name' => 'usuario_recovery',
            'foto_perfil' => null,
            'rol_id' => $role->id,
            'estado' => 1,
        ]);

        $response = $this->from('/forgot-password')->post(route('password.email'), [
            'email' => $user->email,
            // Sin g-recaptcha-response para simular widget atascado en entorno local.
        ]);

        $response->assertRedirect('/forgot-password');
        $response->assertSessionHasErrors(['g-recaptcha-response']);
        $response->assertSessionDoesntHaveErrors(['captcha']);
    }

    public function test_password_reset_completes_and_removes_the_recovery_record(): void
    {
        config([
            'services.recaptcha.enabled' => false,
        ]);

        $role = Role::create(['nombre' => 'Cliente']);

        $user = User::create([
            'nombre_completo' => 'Usuario Recuperacion',
            'tipo_documento' => 'CC',
            'identificacion' => '1099000012',
            'fecha_nacimiento' => '1990-01-01',
            'email' => 'recovery2@example.com',
            'password' => Hash::make('Password*123'),
            'verificado' => true,
            'token_verificacion' => null,
            'user_name' => 'usuario_recovery_2',
            'foto_perfil' => null,
            'rol_id' => $role->id,
            'estado' => 1,
        ]);

        $passwordReset = PasswordReset::create([
            'user_id' => $user->id,
            'token' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->from('/reset-password?email=' . urlencode($user->email))->post(route('password.update'), [
            'email' => $user->email,
            'code' => '123456',
            'password' => 'NuevaClave!123',
            'password_confirmation' => 'NuevaClave!123',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseMissing('password_resets', ['id' => $passwordReset->id]);
    }
}
