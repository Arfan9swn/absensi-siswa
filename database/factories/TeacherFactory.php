<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Major;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Teacher>
 */
class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition(): array
    {
        $user = User::factory()->create([
            'role' => 'guru',
            'identifier' => fake()->unique()->numerify('#############'),
            'identifier_type' => 'nip',
        ]);

        return [
            'user_id' => $user->id,
            'nip' => $user->identifier,
            'major_id' => Major::inRandomOrder()->first()?->id ?? Major::factory()->create()->id,
            'is_homeroom' => false,
            'is_head_of_major' => false,
        ];
    }

    public function homeroom(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_homeroom' => true,
        ]);
    }

    public function headOfMajor(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_head_of_major' => true,
        ]);
    }

    public function both(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_homeroom' => true,
            'is_head_of_major' => true,
        ]);
    }
}
