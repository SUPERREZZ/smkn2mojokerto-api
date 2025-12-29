<?php

namespace Database\Factories;

use App\Models\JadwalPelajaran;
use App\Models\PenugasanMengajar;
use Illuminate\Database\Eloquent\Factories\Factory;

class JadwalPelajaranFactory extends Factory
{
    protected $model = JadwalPelajaran::class;

    public function definition(): array
    {
        $jamKe = fake()->numberBetween(1, 10);

        return [
            'penugasan_mengajar_id' => PenugasanMengajar::inRandomOrder()->first()?->id,
            'hari'                  => fake()->randomElement(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat']),
            'jam_ke'                => $jamKe,
            'jam_mulai'             => sprintf('%02d:00', 6 + $jamKe),
            'jam_selesai'           => sprintf('%02d:45', 6 + $jamKe),
        ];
    }
}