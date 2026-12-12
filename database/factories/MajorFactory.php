<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Major;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Major>
 */
class MajorFactory extends Factory
{
    protected $model = Major::class;

    public function definition(): array
    {
        static $codes = ['RPL', 'TKJ', 'MM', 'AK', 'BC', 'OTKP'];
        static $names = [
            'RPL' => 'Rekayasa Perangkat Lunak',
            'TKJ' => 'Teknik Komputer dan Jaringan',
            'MM' => 'Multimedia',
            'AK' => 'Akuntansi',
            'BC' => 'Bisnis Daring dan Pemasaran',
            'OTKP' => 'Otomatisasi Tata Kelola Perkantoran',
        ];

        $code = fake()->unique()->randomElement($codes);

        return [
            'code' => $code,
            'name' => $names[$code] ?? $code,
        ];
    }
}
