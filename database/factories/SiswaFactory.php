<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition(): array
    {
        return [
            'nis'      => fake()->unique()->numberBetween(22000, 29999),
            'nama'     => fake()->name(),
            'kelas_id' => Kelas::inRandomOrder()->first()?->id ?? null,
            'wali_id'  => User::where('role', 'orang_tua')->inRandomOrder()->first()?->id ?? null,
            'aktif'    => true,
        ];
    }
}