<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        static $subjects = [
            ['code' => 'BIND', 'name' => 'Bahasa Indonesia'],
            ['code' => 'BING', 'name' => 'Bahasa Inggris'],
            ['code' => 'MTK', 'name' => 'Matematika'],
            ['code' => 'IPA', 'name' => 'Ilmu Pengetahuan Alam'],
            ['code' => 'IPS', 'name' => 'Ilmu Pengetahuan Sosial'],
            ['code' => 'PKN', 'name' => 'Pendidikan Kewarganegaraan'],
            ['code' => 'PJOK', 'name' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan'],
            ['code' => 'AGAMA', 'name' => 'Pendidikan Agama'],
            ['code' => 'SBK', 'name' => 'Seni Budaya dan Keterampilan'],
            ['code' => 'TI', 'name' => 'Teknologi Informasi'],
            ['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak'],
            ['code' => 'TKJ', 'name' => 'Teknik Komputer Jaringan'],
            ['code' => 'MM', 'name' => 'Multimedia'],
            ['code' => 'BASDAT', 'name' => 'Basis Data'],
            ['code' => 'PBO', 'name' => 'Pemrograman Berorientasi Objek'],
        ];

        $subject = fake()->unique()->randomElement($subjects);

        return [
            'code' => $subject['code'],
            'name' => $subject['name'],
        ];
    }
}
