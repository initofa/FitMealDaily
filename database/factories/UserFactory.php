<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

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
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'no_wa' => '628' . fake()->numerify('#########'),
            'aktif' => true,
            'remember_token' => Str::random(10),
        ];
    }

    /** Role diberikan lewat Spatie; pastikan RolePermissionSeeder sudah dijalankan. */
    public function admin(): static
    {
        return $this->afterCreating(fn (User $u) => $u->assignRole('admin'));
    }

    public function dapur(): static
    {
        return $this->afterCreating(fn (User $u) => $u->assignRole('dapur'));
    }

    public function pelanggan(): static
    {
        return $this->afterCreating(fn (User $u) => $u->assignRole('pelanggan'));
    }

    public function nonaktif(): static
    {
        return $this->state(fn () => ['aktif' => false]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
