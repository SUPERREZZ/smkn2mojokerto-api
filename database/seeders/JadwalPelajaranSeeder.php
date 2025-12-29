<?php

namespace Database\Seeders;

use App\Models\JadwalPelajaran;
use App\Models\PenugasanMengajar;
use Illuminate\Database\Seeder;

class JadwalPelajaranSeeder extends Seeder
{
    public function run(): void
    {
        $penugasanMtk = PenugasanMengajar::first();
        $penugasanPbo = PenugasanMengajar::skip(1)->first();

        JadwalPelajaran::create([
            'penugasan_mengajar_id' => $penugasanMtk?->id,
            'hari'                  => 'Senin',
            'jam_ke'                => 1,
            'jam_mulai'             => '07:00',
            'jam_selesai'           => '07:45',
        ]);

        JadwalPelajaran::create([
            'penugasan_mengajar_id' => $penugasanPbo?->id,
            'hari'                  => 'Selasa',
            'jam_ke'                => 2,
            'jam_mulai'             => '08:00',
            'jam_selesai'           => '08:45',
        ]);
    }
}