<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ClassModel;
use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Schedule>
 */
class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];
        $startHours = [7, 8, 9, 10, 11, 12, 13];
        $startHour = fake()->randomElement($startHours);
        $endHour = $startHour + fake()->numberBetween(1, 2);

        return [
            'class_id' => ClassModel::inRandomOrder()->first()?->id ?? ClassModel::factory()->create()->id,
            'subject_id' => Subject::inRandomOrder()->first()?->id ?? Subject::factory()->create()->id,
            'teacher_id' => Teacher::inRandomOrder()->first()?->id ?? Teacher::factory()->create()->id,
            'day' => fake()->randomElement($days),
            'start_time' => sprintf('%02d:00:00', $startHour),
            'end_time' => sprintf('%02d:00:00', $endHour),
        ];
    }
}
