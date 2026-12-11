<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClassModel>
 */
class ClassFactory extends Factory
{
    protected $model = ClassModel::class;

    public function definition(): array
    {
        $grades = ['X', 'XI', 'XII'];
        $major = Major::inRandomOrder()->first() ?? Major::factory()->create();
        $grade = fake()->randomElement($grades);
        $number = fake()->numberBetween(1, 3);

        return [
            'name' => "{$grade} {$major->code} {$number}",
            'major_id' => $major->id,
            'homeroom_teacher_id' => null,
        ];
    }
}