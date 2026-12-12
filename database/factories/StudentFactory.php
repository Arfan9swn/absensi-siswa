<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ClassModel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $user = User::factory()->create([
            'role' => 'siswa',
            'password' => Hash::make('password'),
        ]);

        $class = ClassModel::inRandomOrder()->first() ?? ClassModel::factory()->create();

        return [
            'user_id' => $user->id,
            'class_id' => $class->id,
            'nis' => fake()->unique()->numerify('################'),
        ];
    }
}
