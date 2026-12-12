<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'identifier' => fake()->unique()->numerify('#############'),
            'identifier_type' => 'nis',
            'role' => 'siswa',
            'password' => bcrypt('secret'),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'identifier' => '198001012005011001',
            'identifier_type' => 'nip',
            'role' => 'admin',
        ]);
    }

    public function guru(): static
    {
        return $this->state(fn (array $attributes) => [
            'identifier' => '198502022010012002',
            'identifier_type' => 'nip',
            'role' => 'guru',
        ]);
    }

    public function siswa(): static
    {
        return $this->state(fn (array $attributes) => [
            'identifier' => fake()->unique()->numerify('################'),
            'identifier_type' => 'nis',
            'role' => 'siswa',
        ]);
    }
}
