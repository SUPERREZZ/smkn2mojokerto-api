<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanMengajar;
use App\Models\User;
use Illuminate\Database\Seeder;

class PenugasanMengajarSeeder extends Seeder
{
    public function run(): void
    {
        $guruWali  = User::where('email', 'guru.wali@eschool.test')->first();
        $guruMapel = User::where('email', 'guru.mapel@eschool.test')->first();

        $kelasXRPL1   = Kelas::where('nama_kelas', 'X RPL 1')->first();
        $kelasXIRPL1  = Kelas::where('nama_kelas', 'XI RPL 1')->first();

        $mtk = MataPelajaran::where('kode_mapel', 'MTK-10')->first();
        $pbo = MataPelajaran::where('kode_mapel', 'PBO-10')->first();

        // Guru wali mengajar Matematika di X RPL 1
        PenugasanMengajar::create([
            'guru_id'       => $guruWali?->id,
            'kelas_id'      => $kelasXRPL1?->id,
            'mapel_id'      => $mtk?->id,
            'tahun_ajaran'  => '2024/2025',
            'semester'      => 'ganjil',
        ]);

        // Guru mapel mengajar PBO di XI RPL 1
        PenugasanMengajar::create([
            'guru_id'       => $guruMapel?->id,
            'kelas_id'      => $kelasXIRPL1?->id,
            'mapel_id'      => $pbo?->id,
            'tahun_ajaran'  => '2024/2025',
            'semester'      => 'ganjil',
        ]);
    }
}