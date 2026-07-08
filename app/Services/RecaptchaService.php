<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

class RecaptchaService
{
    public function verify(string $token, ?string $ip = null): bool
    {
        $secretKey = (string) config('services.recaptcha.secret_key');
        $verifyUrl = (string) config('services.recaptcha.verify_url');

        if ($secretKey === '' || $token === '') {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(8)->post($verifyUrl, [
                'secret' => $secretKey,
                'response' => $token,
                'remoteip' => $ip,
            ]);

            if (! $response->ok()) {
                return false;
            }

            return (bool) data_get($response->json(), 'success', false);
        } catch (Throwable $e) {
            return false;
        }
    }
}