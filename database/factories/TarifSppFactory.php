<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\TarifSpp;
use Illuminate\Database\Eloquent\Factories\Factory;

class TarifSppFactory extends Factory
{
    protected $model = TarifSpp::class;

    public function definition(): array
    {
        $tingkat = fake()->randomElement(['X', 'XI', 'XII']);

        return [
            'tahun_ajaran' => '2024/2025',
            'tingkat'      => $tingkat,
            'kelas_id'     => null, // boleh diatur per tingkat saja dulu
            'nominal'      => fake()->randomElement([200000, 225000, 250000, 275000]),
        ];
    }
}