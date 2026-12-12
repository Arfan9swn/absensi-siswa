<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->createAdmin();
        $this->createGuru();
        $this->createSiswa();
        $this->createMajors();
        $this->createClasses();
    }

    private function createAdmin(): User
    {
        return User::factory()->admin()->create([
            'name' => 'Admin Sekolah',
            'identifier' => '198001012005011001',
            'identifier_type' => 'nip',
        ]);
    }

    private function createGuru(): array
    {
        $guru = User::factory()->guru()->create([
            'name' => 'Guru BK',
            'identifier' => '198502022010012002',
            'identifier_type' => 'nip',
        ]);

        Teacher::factory()->create([
            'user_id' => $guru->id,
            'major_id' => Major::inRandomOrder()->first()?->id ?? Major::factory()->create()->id,
        ]);

        return [$guru];
    }

    private function createSiswa(): array
    {
        $admin = User::where('identifier_type', 'nip')->first();
        $class = ClassModel::inRandomOrder()->first() ?? ClassModel::factory()->create();

        $user = User::factory()->siswa()->create([
            'name' => 'Siswa Contoh',
            'identifier' => '2425001',
            'identifier_type' => 'nis',
        ]);

        Student::factory()->create([
            'user_id' => $user->id,
            'class_id' => $class->id,
            'nis' => '2425001',
        ]);

        return [$user];
    }

    private function createMajors(): array
    {
        $majors = [];

        $rpl = Major::factory()->create([
            'code' => 'RPL',
            'name' => 'Rekayasa Perangkat Lunak',
        ]);
        $majors[] = $rpl;

        $tkj = Major::factory()->create([
            'code' => 'TKJ',
            'name' => 'Teknik Komputer dan Jaringan',
        ]);
        $majors[] = $tkj;

        $mm = Major::factory()->create([
            'code' => 'MM',
            'name' => 'Multimedia',
        ]);
        $majors[] = $mm;

        return $majors;
    }

    private function createClasses(): array
    {
        $classes = [];

        // RPL class
        $rplMajor = Major::where('code', 'RPL')->first();
        $cls1 = ClassModel::factory()->create([
            'name' => 'X RPL 1',
            'major_id' => $rplMajor?->id,
            'homeroom_teacher_id' => null,
        ]);
        $classes[] = $cls1;

        // TKJ class
        $tkjMajor = Major::where('code', 'TKJ')->first();
        $cls2 = ClassModel::factory()->create([
            'name' => 'X TKJ 1',
            'major_id' => $tkjMajor?->id,
            'homeroom_teacher_id' => null,
        ]);
        $classes[] = $cls2;

        return $classes;
    }
}
