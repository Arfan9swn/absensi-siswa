<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $majors = $this->createMajors();
        $classes = $this->createClasses($majors);
        $admin = $this->createAdmin();
        $teacher = $this->createTeacher($majors[0]);
        $student = $this->createStudent($classes[0]);
        $this->createSubjects();
        $this->createSchedules($classes, $teacher);
        $this->createAttendances($student);
    }

    private function createMajors(): array
    {
        $data = [
            ['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak'],
            ['code' => 'TKJ', 'name' => 'Teknik Komputer dan Jaringan'],
            ['code' => 'MM', 'name' => 'Multimedia'],
        ];

        return collect($data)->map(fn ($d) => Major::firstOrCreate(
            ['code' => $d['code']],
            ['name' => $d['name']],
        ))->all();
    }

    private function createClasses(array $majors): array
    {
        $rpl = Major::where('code', 'RPL')->first();
        $tkj = Major::where('code', 'TKJ')->first();
        $mm = Major::where('code', 'MM')->first();

        $data = [
            ['name' => 'X RPL 1', 'major_id' => $rpl?->id],
            ['name' => 'X RPL 2', 'major_id' => $rpl?->id],
            ['name' => 'X TKJ 1', 'major_id' => $tkj?->id],
            ['name' => 'X MM 1', 'major_id' => $mm?->id],
        ];

        return collect($data)->map(fn ($d) => ClassModel::firstOrCreate(
            ['name' => $d['name']],
            ['major_id' => $d['major_id'], 'homeroom_teacher_id' => null],
        ))->all();
    }

    private function createAdmin(): User
    {
        return User::firstOrCreate(
            ['identifier' => '198001012005011001'],
            [
                'name' => 'Admin Sekolah',
                'phone' => '081234567890',
                'identifier_type' => 'nip',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ],
        );
    }

    private function createTeacher(Major $major): User
    {
        $user = User::firstOrCreate(
            ['identifier' => '198502022010012002'],
            [
                'name' => 'Guru BK',
                'phone' => '081234567891',
                'identifier_type' => 'nip',
                'password' => bcrypt('password'),
                'role' => 'guru',
            ],
        );

        Teacher::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nip' => '198502022010012002',
                'major_id' => $major->id,
                'is_homeroom' => true,
                'is_head_of_major' => false,
            ],
        );

        return $user;
    }

    private function createStudent(ClassModel $class): User
    {
        $user = User::firstOrCreate(
            ['identifier' => '2425001'],
            [
                'name' => 'Siswa Contoh',
                'phone' => '081234567892',
                'identifier_type' => 'nis',
                'password' => bcrypt('password'),
                'role' => 'siswa',
            ],
        );

        Student::firstOrCreate(
            ['nis' => '2425001'],
            [
                'user_id' => $user->id,
                'class_id' => $class->id,
            ],
        );

        return $user;
    }

    private function createSubjects(): array
    {
        $data = [
            ['code' => 'BIND', 'name' => 'Bahasa Indonesia'],
            ['code' => 'BING', 'name' => 'Bahasa Inggris'],
            ['code' => 'MTK', 'name' => 'Matematika'],
            ['code' => 'IPA', 'name' => 'Ilmu Pengetahuan Alam'],
            ['code' => 'IPS', 'name' => 'Ilmu Pengetahuan Sosial'],
            ['code' => 'PKN', 'name' => 'Pendidikan Kewarganegaraan'],
            ['code' => 'PJOK', 'name' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan'],
            ['code' => 'AGAMA', 'name' => 'Pendidikan Agama'],
            ['code' => 'TI', 'name' => 'Teknologi Informasi'],
        ];

        return collect($data)->map(fn ($d) => Subject::firstOrCreate(
            ['code' => $d['code']],
            ['name' => $d['name']],
        ))->all();
    }

    private function createSchedules(array $classes, User $teacher): void
    {
        $teacherModel = Teacher::where('user_id', $teacher->id)->first();
        $subjects = Subject::all();
        $days = ['senin', 'selasa', 'rabu', 'kamis', 'jumat'];
        $times = [
            ['start' => '07:00:00', 'end' => '08:00:00'],
            ['start' => '08:00:00', 'end' => '09:00:00'],
            ['start' => '09:00:00', 'end' => '10:00:00'],
            ['start' => '10:00:00', 'end' => '11:00:00'],
            ['start' => '11:00:00', 'end' => '12:00:00'],
        ];

        if (! $teacherModel || $subjects->isEmpty()) {
            return;
        }

        foreach ($classes as $class) {
            foreach ($days as $index => $day) {
                $subject = $subjects->get($index % $subjects->count());
                $slot = $times[$index % count($times)];

                Schedule::firstOrCreate(
                    [
                        'class_id' => $class->id,
                        'day' => $day,
                        'start_time' => $slot['start'],
                    ],
                    [
                        'subject_id' => $subject->id,
                        'teacher_id' => $teacherModel->id,
                        'end_time' => $slot['end'],
                    ],
                );
            }
        }
    }

    private function createAttendances(User $student): void
    {
        $studentModel = Student::where('user_id', $student->id)->first();

        if (! $studentModel) {
            return;
        }

        $schedules = Schedule::where('class_id', $studentModel->class_id)
            ->whereNotIn('day', ['sabtu', 'minggu'])
            ->get();

        $statuses = ['masuk', 'izin', 'sakit', 'dispen', 'tanpa_keterangan'];

        $englishDays = [
            'senin' => 'Monday',
            'selasa' => 'Tuesday',
            'rabu' => 'Wednesday',
            'kamis' => 'Thursday',
            'jumat' => 'Friday',
        ];

        foreach ($schedules as $schedule) {
            $englishDay = $englishDays[$schedule->day] ?? 'Monday';
            $date = Carbon::parse($englishDay.' next week')->toDateString();
            Attendance::firstOrCreate(
                [
                    'student_id' => $studentModel->id,
                    'schedule_id' => $schedule->id,
                    'date' => $date,
                ],
                [
                    'status' => $statuses[array_rand($statuses)],
                ],
            );
        }
    }
}
