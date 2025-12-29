<?php

namespace Database\Seeders;

use App\Models\MataPelajaran;
use Illuminate\Database\Seeder;

class MataPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        MataPelajaran::create([
            'kode_mapel'  => 'MTK-10',
            'nama_mapel'  => 'Matematika',
        ]);

        MataPelajaran::create([
            'kode_mapel'  => 'PBO-10',
            'nama_mapel'  => 'Pemrograman Berorientasi Objek',
        ]);
    }
}