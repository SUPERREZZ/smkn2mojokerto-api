<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanMengajar;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenugasanMengajarFactory extends Factory
{
    protected $model = PenugasanMengajar::class;

    public function definition(): array
    {
        return [
            'guru_id'      => User::where('role', 'guru')->inRandomOrder()->first()?->id,
            'kelas_id'     => Kelas::inRandomOrder()->first()?->id,
            'mapel_id'     => MataPelajaran::inRandomOrder()->first()?->id,
            'tahun_ajaran' => '2024/2025',
            'semester'     => fake()->randomElement(['ganjil', 'genap']),
        ];
    }
}