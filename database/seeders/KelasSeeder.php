<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $guruWali = User::where('email', 'guru.wali@eschool.test')->first();

        Kelas::create([
            'nama_kelas'    => 'X RPL 1',
            'tingkat'       => 'X',
            'jurusan'       => 'RPL',
            'wali_kelas_id' => $guruWali?->id,
        ]);

        Kelas::create([
            'nama_kelas'    => 'XI RPL 1',
            'tingkat'       => 'XI',
            'jurusan'       => 'RPL',
            'wali_kelas_id' => $guruWali?->id,
        ]);
    }
}