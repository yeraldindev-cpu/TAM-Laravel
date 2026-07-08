<?php

namespace Database\Factories;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre_completo' => fake()->name(),
            'tipo_documento' => 'CC',
            'identificacion' => fake()->unique()->numerify('##########'),
            'fecha_nacimiento' => fake()->date(),
            'email' => fake()->unique()->safeEmail(),
            'password' => static::$password ??= Hash::make('password'),
            'verificado' => true,
            'token_verificacion' => null,
            'user_name' => fake()->unique()->userName(),
            'foto_perfil' => null,
            'rol_id' => Role::firstOrCreate(['nombre' => 'cliente'])->id,
            'estado' => 1,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'verificado' => false,
        ]);
    }
}
