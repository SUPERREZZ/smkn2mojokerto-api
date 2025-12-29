<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\TarifSpp;
use Illuminate\Database\Seeder;

class TarifSppSeeder extends Seeder
{
    public function run(): void
    {
        $kelasXRPL1  = Kelas::where('nama_kelas', 'X RPL 1')->first();
        $kelasXIRPL1 = Kelas::where('nama_kelas', 'XI RPL 1')->first();

        TarifSpp::create([
            'tahun_ajaran' => '2024/2025',
            'tingkat'      => 'X',
            'kelas_id'     => $kelasXRPL1?->id,
            'nominal'      => 250000,
        ]);

        TarifSpp::create([
            'tahun_ajaran' => '2024/2025',
            'tingkat'      => 'XI',
            'kelas_id'     => $kelasXIRPL1?->id,
            'nominal'      => 275000,
        ]);
    }
}