<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kelasXRPL1 = Kelas::where('nama_kelas', 'X RPL 1')->first();
        $kelasXIRPL1 = Kelas::where('nama_kelas', 'XI RPL 1')->first();
        $ortu = User::where('role', 'orang_tua')->first();

        Siswa::create([
            'nis'      => '23001',
            'nama'     => 'Siswa Satu',
            'kelas_id' => $kelasXRPL1?->id,
            'wali_id'  => $ortu?->id,
            'aktif'    => true,
        ]);

        Siswa::create([
            'nis'      => '23002',
            'nama'     => 'Siswa Dua',
            'kelas_id' => $kelasXRPL1?->id,
            'wali_id'  => $ortu?->id,
            'aktif'    => true,
        ]);

        Siswa::create([
            'nis'      => '22001',
            'nama'     => 'Siswa Tiga',
            'kelas_id' => $kelasXIRPL1?->id,
            'wali_id'  => $ortu?->id,
            'aktif'    => true,
        ]);
    }
}