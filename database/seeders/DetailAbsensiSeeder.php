<?php

namespace Database\Seeders;

use App\Models\DetailAbsensi;
use App\Models\SesiAbsensi;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class DetailAbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $sesi = SesiAbsensi::first();

        if (! $sesi) {
            return;
        }

        $siswaList = Siswa::where('kelas_id', $sesi->kelas_id)->get();

        foreach ($siswaList as $index => $siswa) {
            $status = $index === 0 ? 'A' : 'H'; // 1 siswa Alfa, lainnya Hadir

            DetailAbsensi::create([
                'sesi_absensi_id' => $sesi->id,
                'siswa_id'        => $siswa->id,
                'status'          => $status,
                'keterangan'      => $status === 'A' ? 'Tidak hadir tanpa keterangan' : null,
            ]);
        }
    }
}