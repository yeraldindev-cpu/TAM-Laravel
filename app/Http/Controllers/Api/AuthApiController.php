<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\VerificationCodeMail;
use App\Services\VerificationCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class AuthApiController extends Controller
{
    public function resendVerification(Request $request)
    {
        $request->validate([
            'user_id' => ['nullable','integer'],
            'email' => ['nullable','email'],
        ]);

        $user = null;
        if ($request->filled('user_id')) {
            $user = User::find($request->input('user_id'));
        } elseif ($request->filled('email')) {
            $user = User::where('email', $request->input('email'))->first();
        }

        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado.'], 404);
        }

        if ($user->verificado) {
            return response()->json(['success' => false, 'message' => 'La cuenta ya está verificada.'], 400);
        }

        $service = app(VerificationCodeService::class);
        $state = $service->status($user);

        if ($state['attemptsLeft'] <= 0) {
            return response()->json(['success' => false, 'message' => 'Límite de reenvíos alcanzado.'], 429);
        }

        if (! $state['isExpired']) {
            return response()->json(['success' => false, 'message' => 'Aún no puedes reenviar el código. Espera a que expire.','seconds_left' => $state['secondsLeft']], 400);
        }

        // Throttle by IP+user to avoid abuse
        $throttleKey = 'api:resend_verification:' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            return response()->json(['success' => false, 'message' => 'Demasiadas solicitudes. Intenta más tarde.'], 429);
        }

        RateLimiter::hit($throttleKey, 60);

        $newCode = $service->issue($user);

        try {
            Mail::to($user->email)->send(new VerificationCodeMail($user->nombre_completo, $newCode));
        } catch (\Throwable $e) {
            report($e);
        }

        $newState = $service->status($user);

        return response()->json([
            'success' => true,
            'message' => 'Código enviado al correo.',
            'expires_in' => $newState['secondsLeft'],
            'attempts_left' => $newState['attemptsLeft'],
        ], 200);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'user_id' => ['required','integer'],
            'code' => ['required','digits:6'],
        ]);

        $user = User::find($request->input('user_id'));

        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Usuario no encontrado.'], 404);
        }

        if ($user->verificado) {
            return response()->json(['success' => false, 'message' => 'La cuenta ya está verificada.'], 400);
        }

        $service = app(VerificationCodeService::class);
        $state = $service->status($user);

        if ($state['isExpired']) {
            return response()->json(['success' => false, 'message' => 'El código expiró. Solicita uno nuevo.'], 410);
        }

        // Rate limit verify attempts per user+ip
        $verifyKey = 'api:verify:' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($verifyKey, 10)) {
            $seconds = RateLimiter::availableIn($verifyKey);
            return response()->json(['success' => false, 'message' => "Demasiados intentos. Espera {$seconds} segundos."], 429);
        }

        if (! $service->isValid($user, (string) $request->input('code'))) {
            RateLimiter::hit($verifyKey, 300);
            return response()->json(['success' => false, 'message' => 'Código incorrecto.'], 400);
        }

        RateLimiter::clear($verifyKey);

        $service->markVerified($user);

        return response()->json([
            'success' => true,
            'message' => 'Cuenta verificada.',
            'user' => [
                'id' => $user->id,
                'user_name' => $user->user_name,
                'email' => $user->email,
            ],
        ], 200);
    }
}
