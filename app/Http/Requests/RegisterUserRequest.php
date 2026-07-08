<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_completo' => ['required', 'string', 'max:100'],
            'tipo_documento' => ['nullable', 'string', 'max:10'],
            'identificacion' => ['required', 'string', 'max:20', 'unique:usuarios,identificacion'],
            'fecha_nacimiento' => [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(18)->toDateString(),
                'after_or_equal:' . now()->subYears(100)->toDateString(),
            ],
            'email' => ['required', 'email', 'max:100', 'unique:usuarios,email', function ($attribute, $value, $fail) {
                $domain = strtolower(trim((string) str_replace([' ', "\t", "\n", "\r"], '', $value)));
                $domain = substr($domain, strpos($domain, '@') + 1);
                $allowedDomains = ['gmail.com', 'hotmail.com', 'outlook.com', 'yahoo.com', 'live.com', 'icloud.com', 'tam.com.co', 'tam.local', 'example.com', 'example.org', 'example.net'];

                if ($domain === '' || ! in_array($domain, $allowedDomains, true)) {
                    $fail('Solo se permiten correos con dominios autorizados.');
                }
            }],
            'user_name' => ['required', 'string', 'max:100', 'unique:usuarios,user_name', 'regex:/^[A-Za-z0-9._-]{3,30}$/'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Z])(?=.*[^A-Za-z0-9]).+$/'],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
            'identificacion.required' => 'La identificación es obligatoria.',
            'identificacion.unique' => 'Esa identificación ya está registrada.',
            'fecha_nacimiento.required' => 'La fecha de nacimiento es obligatoria.',
            'fecha_nacimiento.date' => 'Ingresa una fecha de nacimiento válida.',
            'fecha_nacimiento.before_or_equal' => 'Debes tener al menos 18 años para registrarte.',
            'fecha_nacimiento.after_or_equal' => 'La edad máxima permitida para registrarse es de 100 años.',
            'email.required' => 'El email es obligatorio.',
            'email.email' => 'Ingresa un email con formato válido.',
            'email.unique' => 'Ese correo ya está registrado.',
            'user_name.required' => 'El usuario es obligatorio.',
            'user_name.unique' => 'Ese usuario ya está en uso.',
            'user_name.regex' => 'El nombre de usuario solo puede contener letras, números, puntos, guiones y guiones bajos.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe incluir al menos 1 mayúscula y 1 carácter especial.',
            'terms.accepted' => 'Debes aceptar los Términos y Condiciones para registrarte.',
        ];
    }
}
