<?php

namespace Database\Factories;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\TagihanSpp;
use App\Models\TarifSpp;
use Illuminate\Database\Eloquent\Factories\Factory;

class TagihanSppFactory extends Factory
{
    protected $model = TagihanSpp::class;

    public function definition(): array
    {
        $siswa = Siswa::inRandomOrder()->first();
        $kelas = $siswa?->kelas;
        $tarif = TarifSpp::where('tahun_ajaran', '2024/2025')
            ->where('tingkat', $kelas?->tingkat ?? 'X')
            ->first();

        $bulan = fake()->numberBetween(1, 12);
        $tahun = 2024;

        return [
            'siswa_id'    => $siswa?->id,
            'kelas_id'    => $kelas?->id,
            'tarif_spp_id'=> $tarif?->id,
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'nominal'     => $tarif?->nominal ?? 250000,
            'jatuh_tempo' => now()->setMonth($bulan)->setYear($tahun)->startOfMonth()->addDays(9),
            'status'      => fake()->randomElement(['belum_bayar', 'sebagian', 'lunas']),
        ];
    }
}