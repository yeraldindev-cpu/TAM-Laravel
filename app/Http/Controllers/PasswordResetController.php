<?php

namespace App\Http\Controllers;

use App\Mail\PasswordResetCodeMail;
use App\Models\PasswordReset;
use App\Models\User;
use App\Services\RecaptchaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Database\QueryException;

class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function showReset(Request $request)
    {
        $email = $request->query('email', '');
        $expiresAt = null;

        if ($email) {
            $user = User::query()->where('email', '=', $email)->first();
            if ($user) {
                $passwordReset = PasswordReset::query()
                    ->where('user_id', '=', $user->id)
                    ->where('expires_at', '>', Carbon::now()->toDateTimeString())
                    ->first();

                if ($passwordReset) {
                    $expiresAt = $passwordReset->expires_at;
                }
            }
        }

        return view('auth.reset-password', [
            'email' => $email,
            'expiresAt' => $expiresAt,
        ]);
    }

    public function sendResetCode(Request $request)
    {
        if ($captchaResponse = $this->validateCaptcha($request)) {
            return $captchaResponse;
        }

        $request->validate([
            'email' => ['required', 'email', 'exists:usuarios,email'],
        ]);

        $email = strtolower(trim((string) $request->email));
        $requestKey = 'pwd-reset-request:' . sha1($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($requestKey, 3)) {
            $seconds = RateLimiter::availableIn($requestKey);
            return back()->withErrors([
                'email' => "Demasiados intentos. Espera {$seconds} segundos para solicitar otro código.",
            ])->withInput();
        }

        $user = User::query()->where('email', '=', $email)->first();
        $resetCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = Carbon::now()->addMinutes(5);
        $hashedCode = Hash::make($resetCode);

        $resetRecord = PasswordReset::query()->where('user_id', '=', $user->id)->first();

        if ($resetRecord) {
            $resetRecord->token = $hashedCode;
            $resetRecord->expires_at = $expiresAt;

            try {
                $resetRecord->save();
            } catch (QueryException $e) {
                $resetRecord->token = $resetCode;
                $resetRecord->expires_at = $expiresAt;
                $resetRecord->save();
            }
        } else {
            try {
                PasswordReset::query()->create([
                    'user_id' => $user->id,
                    'token' => $hashedCode,
                    'expires_at' => $expiresAt,
                ]);
            } catch (QueryException $e) {
                PasswordReset::query()->create([
                    'user_id' => $user->id,
                    'token' => $resetCode,
                    'expires_at' => $expiresAt,
                ]);
            }
        }

        RateLimiter::hit($requestKey, 300);

        try {
            Mail::to($user->email)->send(new PasswordResetCodeMail($user->nombre_completo, $resetCode));
        } catch (\Throwable $e) {
            // fallback para entorno local sin SMTP
            $request->session()->flash('reset_code', $resetCode);
        }

        return redirect()
            ->route('password.reset', ['email' => $user->email])
            ->with('status', 'Te enviamos un código de recuperación a tu correo.');
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:usuarios,email'],
            'code' => ['required', 'digits:6'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[A-Z])(?=.*[^A-Za-z0-9]).+$/',
                'confirmed',
            ],
        ], [
            'email.exists' => 'No encontramos una cuenta con ese correo.',
            'code.required' => 'El código de recuperación es obligatorio.',
            'code.digits' => 'El código debe tener exactamente 6 dígitos numéricos.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe incluir al menos una mayúscula y un carácter especial.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
        ]);

        $email = strtolower(trim((string) $request->email));
        $inputCode = trim((string) $request->code);
        $verifyKey = 'pwd-reset-verify:' . sha1($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($verifyKey, 5)) {
            $seconds = RateLimiter::availableIn($verifyKey);
            return back()->withErrors([
                'code' => "Demasiados intentos. Espera {$seconds} segundos antes de reintentar.",
            ])->withInput();
        }

        $user = User::query()->where('email', '=', $email)->first();

        $passwordReset = null;
        if ($user) {
            $passwordReset = PasswordReset::query()
                ->where('user_id', '=', $user->id)
                ->where('expires_at', '>', Carbon::now()->toDateTimeString())
                ->first();
        }

        $isValidCode = false;
        if ($passwordReset) {
            $storedToken = (string) $passwordReset->token;
            $isValidCode = Hash::check($inputCode, $storedToken) || hash_equals($storedToken, $inputCode);
        }

        if (! $passwordReset || ! $isValidCode) {
            RateLimiter::hit($verifyKey, 300);
            return back()->withErrors(['code' => 'Código inválido o expirado'])->withInput();
        }

        RateLimiter::clear($verifyKey);

        $user = $passwordReset->user;

        if (Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'No puede iniciar con una contraseña antigua.'])->withInput();
        }

        $user->password = Hash::make($request->password);
        $user->save();

        PasswordReset::query()
            ->where('id', '=', $passwordReset->id)
            ->delete();

        return redirect('/login')->with('status', 'Contraseña restablecida exitosamente. Ahora puedes iniciar sesión.');
    }

    private function validateCaptcha(Request $request)
    {
        $isEnabled = (bool) config('services.recaptcha.enabled');
        $siteKey = trim((string) config('services.recaptcha.site_key'));
        $secretKey = trim((string) config('services.recaptcha.secret_key'));

        if (! $isEnabled) {
            return null;
        }

        if ($siteKey === '' || $secretKey === '') {
            return back()->withErrors([
                'captcha' => 'CAPTCHA no está configurado correctamente. Define RECAPTCHA_SITE_KEY y RECAPTCHA_SECRET_KEY en tu archivo .env.',
            ])->withInput($request->except(['password', 'password_confirmation']));
        }

        $token = trim((string) $request->input('g-recaptcha-response'));

        if ($token === '') {
            return back()->withErrors([
                'g-recaptcha-response' => 'Confirma que no eres un robot.',
            ])->withInput($request->except(['password', 'password_confirmation']));
        }

        $isValidCaptcha = app(RecaptchaService::class)
            ->verify($token, $request->ip());

        if ($isValidCaptcha) {
            return null;
        }

        return back()->withErrors([
            'captcha' => 'No se pudo validar el CAPTCHA. Inténtalo de nuevo.',
        ])->withInput($request->except(['password', 'password_confirmation']));
    }
}
