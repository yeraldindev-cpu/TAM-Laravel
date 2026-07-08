<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecaptchaValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_recaptcha_token_when_enabled(): void
    {
        config([
            'services.recaptcha.enabled' => true,
            'services.recaptcha.site_key' => 'test-site-key',
            'services.recaptcha.secret_key' => 'test-secret-key',
        ]);

        $this->app['env'] = 'production';

        $response = $this->from('/register')->post(route('register.post'), [
            'nombre_completo' => 'Ana Test',
            'tipo_documento' => 'CC',
            'identificacion' => '1234567890',
            'fecha_nacimiento' => '1990-01-01',
            'email' => 'ana@example.com',
            'user_name' => 'ana.test',
            'password' => 'ClaveSegura!1',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors(['g-recaptcha-response']);
    }
}
