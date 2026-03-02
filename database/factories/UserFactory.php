<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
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
            'email_contacto' => fake()->unique()->safeEmail(),
            'telefono_movil' => fake()->phoneNumber(),
            'id_rol' => 3, // Default Cliente
            'avatar' => null,
            // 'email_verified_at' => now(), // Not in schema based on previous checks, but assuming consistent with Auth
        ];
    }

    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (User $user) {
            \App\Models\CredencialesAcceso::create([
                'id_usuario' => $user->id_usuario,
                'password_hash' => static::$password ??= Hash::make('password'),
            ]);
        });
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            // 'email_verified_at' => null, // Commented out as column might not exist or is different
        ]);
    }
}
