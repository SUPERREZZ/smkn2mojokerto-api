<?php

namespace Database\Seeders;

use App\Models\JadwalPelajaran;
use App\Models\SesiAbsensi;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class SesiAbsensiSeeder extends Seeder
{
    public function run(): void
    {
        $jadwal = JadwalPelajaran::with('penugasanMengajar.kelas', 'penugasanMengajar.mataPelajaran', 'penugasanMengajar.guru')->first();

        if (! $jadwal) {
            return;
        }

        $penugasan = $jadwal->penugasanMengajar;

        SesiAbsensi::create([
            'jadwal_id' => $jadwal->id,
            'kelas_id'  => $penugasan->kelas_id,
            'mapel_id'  => $penugasan->mapel_id,
            'guru_id'   => $penugasan->guru_id,
            'tanggal'   => Carbon::today(),
            'materi'    => 'Pengenalan materi awal',
            'catatan'   => 'Pertemuan perdana',
        ]);
    }
}