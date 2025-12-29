<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TarifSpp;
use App\Models\TagihanSpp;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TagihanSppSeeder extends Seeder
{
    public function run(): void
    {
        $tahun = 2024;
        $bulan = 9; // September contoh

        $siswaList = Siswa::all();

        foreach ($siswaList as $siswa) {
            $kelas = $siswa->kelas;
            $tarif = TarifSpp::where('tahun_ajaran', '2024/2025')
                ->where(function ($q) use ($kelas) {
                    $q->where('kelas_id', $kelas?->id)
                      ->orWhereNull('kelas_id');
                })
                ->first();

            TagihanSpp::create([
                'siswa_id'    => $siswa->id,
                'kelas_id'    => $kelas?->id,
                'tarif_spp_id'=> $tarif?->id,
                'bulan'       => $bulan,
                'tahun'       => $tahun,
                'nominal'     => $tarif?->nominal ?? 250000,
                'jatuh_tempo' => Carbon::create($tahun, $bulan, 10),
                'status'      => 'belum_bayar',
            ]);
        }
    }
}