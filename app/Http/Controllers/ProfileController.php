<?php

namespace App\Http\Controllers;

use App\Models\DireccionUsuario;
use App\Models\TelefonoUsuario;
use App\Services\RecaptchaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load(['telefonoUsuario', 'direccionUsuario']);

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nombre_completo' => ['required', 'string', 'max:100'],
            'tipo_documento' => ['required', 'string', 'max:10'],
            'identificacion' => ['required', 'string', 'max:20', 'unique:usuarios,identificacion,' . $user->id],
            'fecha_nacimiento' => [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(18)->toDateString(),
                'after_or_equal:' . now()->subYears(100)->toDateString(),
            ],
            'email' => ['required', 'email', 'max:100', 'unique:usuarios,email,' . $user->id],
            'user_name' => ['required', 'string', 'max:100', 'unique:usuarios,user_name,' . $user->id],
            'foto_perfil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'telefono' => ['nullable', 'string', 'max:15'],
            'direccion' => ['nullable', 'string', 'max:150'],
            'barrio' => ['nullable', 'string', 'max:100'],
            'ciudad' => ['nullable', 'string', 'max:100'],
            'departamento' => ['nullable', 'string', 'max:100'],
            'pais' => ['nullable', 'string', 'max:100'],
        ], [
            'fecha_nacimiento.before_or_equal' => 'Debes tener al menos 18 años.',
            'fecha_nacimiento.after_or_equal' => 'La edad máxima permitida es de 100 años.',
            'foto_perfil.image' => 'La foto de perfil debe ser una imagen válida.',
            'foto_perfil.mimes' => 'La foto de perfil debe estar en formato JPG, JPEG, PNG o WEBP.',
            'foto_perfil.max' => 'La foto de perfil no puede superar 5 MB.',
            'foto_perfil.uploaded' => 'No se pudo cargar la imagen. Intenta con un archivo más ligero.',
        ]);

        $photoPath = null;
        if ($request->hasFile('foto_perfil')) {
            $photoFile = $request->file('foto_perfil');
            $fileName = 'user-' . $user->id . '-' . Str::uuid() . '.' . $photoFile->extension();
            $destination = public_path('assets/img/profiles');

            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $photoFile->move($destination, $fileName);
            $photoPath = 'assets/img/profiles/' . $fileName;
        }

        DB::transaction(function () use ($user, $validated, $photoPath) {
            $userData = [
                'nombre_completo' => $validated['nombre_completo'],
                'tipo_documento' => $validated['tipo_documento'],
                'identificacion' => $validated['identificacion'],
                'fecha_nacimiento' => $validated['fecha_nacimiento'],
                'email' => $validated['email'],
                'user_name' => $validated['user_name'],
            ];

            if ($photoPath) {
                if ($user->foto_perfil && Str::startsWith($user->foto_perfil, 'assets/img/profiles/')) {
                    $oldPath = public_path($user->foto_perfil);
                    if (is_file($oldPath)) {
                        @unlink($oldPath);
                    }
                }

                $userData['foto_perfil'] = $photoPath;
            }

            $user->update($userData);

            if (! empty($validated['telefono'])) {
                TelefonoUsuario::updateOrCreate(
                    ['usuario_id' => $user->id],
                    ['telefono' => $validated['telefono']]
                );
            }

            $addressFields = ['direccion', 'barrio', 'ciudad', 'departamento', 'pais'];
            $hasAddressInput = collect($addressFields)->contains(fn ($field) => ! empty($validated[$field] ?? null));

            if ($hasAddressInput) {
                $currentAddress = $user->direccionUsuario;

                DireccionUsuario::updateOrCreate(
                    ['usuario_id' => $user->id],
                    [
                        'direccion' => $validated['direccion'] ?? $currentAddress->direccion ?? '',
                        'barrio' => $validated['barrio'] ?? $currentAddress->barrio ?? null,
                        'ciudad' => $validated['ciudad'] ?? $currentAddress->ciudad ?? '',
                        'departamento' => $validated['departamento'] ?? $currentAddress->departamento ?? '',
                        'pais' => $validated['pais'] ?? $currentAddress->pais ?? '',
                    ]
                );
            }
        });

        Auth::setUser($user->fresh());

        return back()->with('status', 'Tu información fue actualizada correctamente.');
    }

    public function editPassword()
    {
        return view('profile.password');
    }

    public function updatePassword(Request $request)
    {
        if ($captchaResponse = $this->validateCaptcha($request)) {
            return $captchaResponse;
        }

        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'regex:/^(?=.*[A-Z])(?=.*[^A-Za-z0-9]).+$/'],
        ], [
            'current_password.required' => 'Debes confirmar tu contraseña actual.',
            'current_password.current_password' => 'La contraseña actual no es correcta.',
            'password.min' => 'La nueva contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de contraseña no coincide.',
            'password.regex' => 'La nueva contraseña debe incluir al menos una mayúscula y un carácter especial.',
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('profile.password.edit')->with('password_status', 'Tu contraseña fue actualizada correctamente.');
    }

    private function validateCaptcha(Request $request)
    {
        $isEnabled = (bool) config('services.recaptcha.enabled');
        $siteKey = (string) config('services.recaptcha.site_key');
        $secretKey = (string) config('services.recaptcha.secret_key');
        $isLocal = app()->environment(['local', 'testing']);

        if (! $isEnabled) {
            return null;
        }

        if ($isLocal) {
            return null;
        }

        if ($siteKey === '' || $secretKey === '') {
            return back()->withErrors([
                'captcha' => 'CAPTCHA no está configurado correctamente. Define RECAPTCHA_SITE_KEY y RECAPTCHA_SECRET_KEY en tu archivo .env.',
            ])->withInput($request->except(['current_password', 'password', 'password_confirmation']));
        }

        $request->validate([
            'g-recaptcha-response' => ['required', 'string'],
        ], [
            'g-recaptcha-response.required' => 'Confirma que no eres un robot.',
        ]);

        $isValidCaptcha = app(RecaptchaService::class)
            ->verify((string) $request->input('g-recaptcha-response'), $request->ip());

        if ($isValidCaptcha) {
            return null;
        }

        return back()->withErrors([
            'captcha' => 'No se pudo validar el CAPTCHA. Inténtalo de nuevo.',
        ])->withInput($request->except(['current_password', 'password', 'password_confirmation']));
    }
}