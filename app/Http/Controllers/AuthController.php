<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\RecaptchaService;
use App\Services\VerificationCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\RateLimiter;
 
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        if ($captchaResponse = $this->validateCaptcha($request)) {
            return $captchaResponse;
        }

        $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $username = trim((string) $request->input('username'));
        $loginKey = 'login:' . sha1($username . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($loginKey, 5)) {
            $seconds = RateLimiter::availableIn($loginKey);
            return back()->withErrors([
                'username' => "Demasiados intentos. Espera {$seconds} segundos antes de volver a intentar.",
            ])->onlyInput('username');
        }

        $credentials = [
            'user_name' => $username,
            'password' => $request->password,
            'estado' => 1,
            'verificado' => 1,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember')))
        {
            RateLimiter::clear($loginKey);
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        RateLimiter::hit($loginKey, 900);

        return back()->withErrors([
            'username' => 'Las credenciales no coinciden o el usuario no está verificado.',
        ])->onlyInput('username');
    }

    public function register(RegisterUserRequest $request)
    {
        if ($captchaResponse = $this->validateCaptcha($request)) {
            return $captchaResponse;
        }

        $validated = $request->validated();

        $roles = Role::query()->get(['id', 'nombre']);
        $normalizedPreferred = ['cliente', 'usuario', 'user'];
        $roleId = null;

        if ($roles->isNotEmpty()) {
            $preferredRole = $roles->first(function ($role) use ($normalizedPreferred): bool {
                $normalizedName = mb_strtolower(trim((string) $role->nombre));

                return in_array($normalizedName, $normalizedPreferred, true);
            });

            if ($preferredRole) {
                $roleId = (int) $preferredRole->id;
            } else {
                $fallbackRole = $roles->first();
                $roleId = $fallbackRole ? (int) $fallbackRole->id : null;
            }
        }

        $user = User::create([
            'nombre_completo' => $validated['nombre_completo'],
            'tipo_documento' => $validated['tipo_documento'] ?? 'CC',
            'identificacion' => $validated['identificacion'],
            'fecha_nacimiento' => $validated['fecha_nacimiento'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'verificado' => false,
            'user_name' => $validated['user_name'],
            'rol_id' => $roleId ?: 2,
            'estado' => 1,
        ]);

        $token = app(VerificationCodeService::class)->issue($user);
        $mailSent = $this->sendVerificationCode($request, $user, $token);

        // Guardar el id del usuario en sesión para verificar
        $request->session()->put('verification_user_id', $user->id);

        if (! $mailSent) {
            return redirect()
                ->route('verify')
                ->with('status', 'No pudimos enviar el correo de verificación en este momento. Usa el código temporal mostrado abajo o intenta reenviar.');
        }

        return redirect()->route('verify')->with('status', 'Te enviamos un código de verificación a tu correo.');
    }

    public function showVerify(Request $request)
    {
        $user = $this->resolvePendingVerificationUser($request);

        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'No hay una verificación pendiente.']);
        }

        if ($user->verificado) {
            return redirect()->route('login')->with('status', 'Tu cuenta ya fue verificada. Inicia sesión.');
        }

        $verificationState = app(VerificationCodeService::class)->status($user);

        return view('auth.verify-email', array_merge([
            'user' => $user,
        ], $verificationState));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = $this->resolvePendingVerificationUser($request);

        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'No hay una verificación pendiente.']);
        }

        if ($user->verificado) {
            return redirect()->route('login')->with('status', 'Tu cuenta ya fue verificada. Inicia sesión.');
        }

        $verificationService = app(VerificationCodeService::class);
        $verificationState = $verificationService->status($user);

        if ($verificationState['isExpired']) {
            return back()->withErrors(['code' => 'El código expiró. Solicita uno nuevo.']);
        }

        $verifyRateKey = 'verification-verify:' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($verifyRateKey, 5)) {
            $seconds = RateLimiter::availableIn($verifyRateKey);
            return back()->withErrors(['code' => "Demasiados intentos. Espera {$seconds} segundos antes de reintentar."])->withInput();
        }

        if (! $verificationService->isValid($user, (string) $request->code)) {
            RateLimiter::hit($verifyRateKey, 300);
            return back()->withErrors(['code' => 'Código incorrecto.']);
        }

        RateLimiter::clear($verifyRateKey);

        $verificationService->markVerified($user);

        Auth::login($user);
        $request->session()->forget('verification_user_id');
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function resendVerification(Request $request)
    {
        $user = $this->resolvePendingVerificationUser($request);

        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'No hay una verificación pendiente.']);
        }

        if ($user->verificado) {
            return redirect()->route('login')->with('status', 'Tu cuenta ya fue verificada. Inicia sesión.');
        }

        $state = app(VerificationCodeService::class)->status($user);

        if ($state['attemptsLeft'] <= 0) {
            return back()->withErrors(['code' => 'Has alcanzado el límite de intentos de envío de código. Intenta nuevamente más tarde o contacta al administrador.']);
        }

        if (! $state['isExpired']) {
            return back()->withErrors(['code' => 'Aún no puedes reenviar el código. Espera a que expire el contador.']);
        }

        $newToken = app(VerificationCodeService::class)->issue($user);

        $mailSent = $this->sendVerificationCode($request, $user, $newToken);

        if (! $mailSent) {
            return redirect()
                ->route('verify')
                ->with('status', 'No pudimos reenviar el correo en este momento. Usa el código temporal mostrado abajo o intenta nuevamente.');
        }

        return redirect()->route('verify')->with('status', 'Te enviamos un nuevo código de verificación.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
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

    private function sendVerificationCode(Request $request, User $user, string $code): bool
    {
        try {
            Mail::to($user->email)->send(new VerificationCodeMail($user->nombre_completo, $code));
            return true;
        } catch (\Throwable $e) {
            report($e);

            if (app()->environment(['local', 'testing'])) {
                $request->session()->flash('verification_code', $code);
            }

            return false;
        }
    }

    private function resolvePendingVerificationUser(Request $request): ?User
    {
        $userId = $request->session()->get('verification_user_id');

        if (! $userId) {
            return null;
        }

        return User::query()->find($userId);
    }

}
