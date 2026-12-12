<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendance>
 */
class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        $statuses = ['tanpa_keterangan', 'masuk', 'izin', 'sakit', 'dispen'];

        return [
            'student_id' => Student::inRandomOrder()->first()?->id ?? Student::factory()->create()->id,
            'schedule_id' => Schedule::inRandomOrder()->first()?->id ?? Schedule::factory()->create()->id,
            'date' => fake()->dateTimeBetween('-30 days', 'now'),
            'status' => fake()->randomElement($statuses),
            'marked_by_teacher_id' => Teacher::inRandomOrder()->first()?->id,
            'note' => fake()->optional()->sentence(),
        ];
    }
}
