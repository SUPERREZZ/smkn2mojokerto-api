<?php

namespace Database\Factories;

use App\Models\MataPelajaran;
use Illuminate\Database\Eloquent\Factories\Factory;

class MataPelajaranFactory extends Factory
{
    protected $model = MataPelajaran::class;

    public function definition(): array
    {
        $nama = fake()->randomElement([
            'Matematika',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'PBO',
            'Basis Data',
            'PKN',
        ]);

        return [
            'kode_mapel' => strtoupper(substr($nama, 0, 3)).'-'.fake()->numberBetween(10, 99),
            'nama_mapel' => $nama,
        ];
    }
}