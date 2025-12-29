<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition(): array
    {
        $tingkat = fake()->randomElement(['X', 'XI', 'XII']);
        $jurusan = fake()->randomElement(['RPL', 'LPS', 'DKV', 'TB','APHP']);

        return [
            'nama_kelas'    => $tingkat.' '.$jurusan.' '.fake()->numberBetween(1, 3), // X RPL 1
            'tingkat'       => $tingkat,
            'jurusan'       => $jurusan,
            'wali_kelas_id' => null, // di-set belakangan di seeder
        ];
    }
}