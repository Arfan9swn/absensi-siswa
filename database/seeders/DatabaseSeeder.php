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
        $this->createMajors();
        $this->createClasses();
        $this->createAdmin();
        $this->createGuru();
        $this->createSiswa();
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

    private function createGuru(): array
    {
        $guru = User::firstOrCreate(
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
            ['user_id' => $guru->id],
            [
                'nip' => '198502022010012002',
                'major_id' => Major::inRandomOrder()->first()?->id ?? Major::factory()->create()->id,
            ],
        );

        return [$guru];
    }

    private function createSiswa(): array
    {
        $admin = User::where('identifier_type', 'nip')->first();
        $class = ClassModel::inRandomOrder()->first() ?? ClassModel::factory()->create();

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

        return [$user];
    }

    private function createMajors(): array
    {
        $majors = [];

        $rpl = Major::firstOrCreate(
            ['code' => 'RPL'],
            ['name' => 'Rekayasa Perangkat Lunak'],
        );
        $majors[] = $rpl;

        $tkj = Major::firstOrCreate(
            ['code' => 'TKJ'],
            ['name' => 'Teknik Komputer dan Jaringan'],
        );
        $majors[] = $tkj;

        $mm = Major::firstOrCreate(
            ['code' => 'MM'],
            ['name' => 'Multimedia'],
        );
        $majors[] = $mm;

        return $majors;
    }

    private function createClasses(): array
    {
        $classes = [];

        // RPL class
        $rplMajor = Major::where('code', 'RPL')->first();
        $cls1 = ClassModel::firstOrCreate(
            ['name' => 'X RPL 1'],
            ['major_id' => $rplMajor?->id, 'homeroom_teacher_id' => null],
        );
        $classes[] = $cls1;

        // TKJ class
        $tkjMajor = Major::where('code', 'TKJ')->first();
        $cls2 = ClassModel::firstOrCreate(
            ['name' => 'X TKJ 1'],
            ['major_id' => $tkjMajor?->id, 'homeroom_teacher_id' => null],
        );
        $classes[] = $cls2;

        return $classes;
    }
}
