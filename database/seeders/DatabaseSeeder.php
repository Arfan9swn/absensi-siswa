<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Major;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->createAdmin();
        $this->createMajors();
    }

    private function createAdmin(): User
    {
        return User::factory()->admin()->create([
            'name' => 'Admin Sekolah',
            'phone' => '081234567890',
        ]);
    }

    private function createMajors(): array
    {
        Major::factory()->create([
            'code' => 'RPL',
            'name' => 'Rekayasa Perangkat Lunak',
        ]);

        Major::factory()->create([
            'code' => 'TKJ',
            'name' => 'Teknik Komputer dan Jaringan',
        ]);

        Major::factory()->create([
            'code' => 'MM',
            'name' => 'Multimedia',
        ]);

        return [];
    }
}
