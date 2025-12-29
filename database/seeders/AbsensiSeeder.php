<?php

namespace Database\Seeders;

use App\Models\DetailAbsensi;
use App\Models\JadwalPelajaran;
use App\Models\SesiAbsensi;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua jadwal dengan relasi yang dibutuhkan
        $jadwalList = JadwalPelajaran::with(['penugasanMengajar.kelas', 'penugasanMengajar.mataPelajaran', 'penugasanMengajar.guru'])->get();

        if ($jadwalList->isEmpty()) {
            return;
        }

        foreach ($jadwalList as $jadwal) {
            $penugasan = $jadwal->penugasanMengajar;

            if (! $penugasan || ! $penugasan->kelas || ! $penugasan->mataPelajaran || ! $penugasan->guru) {
                continue;
            }

            // Ambil semua siswa di kelas ini
            $siswaKelas = Siswa::where('kelas_id', $penugasan->kelas_id)->get();

            if ($siswaKelas->isEmpty()) {
                continue;
            }

            // Buat 5 pertemuan terakhir (5 sesi absensi per jadwal)
            for ($i = 1; $i <= 5; $i++) {
                $tanggal = Carbon::now()->subWeeks(5 - $i)->toDateString();

                $sesi = SesiAbsensi::create([
                    'jadwal_id' => $jadwal->id,
                    'kelas_id'  => $penugasan->kelas_id,
                    'mapel_id'  => $penugasan->mapel_id,
                    'guru_id'   => $penugasan->guru_id,
                    'tanggal'   => $tanggal,
                    'materi'    => 'Pertemuan ke-'.$i.' '.$penugasan->mataPelajaran->nama_mapel,
                    'catatan'   => null,
                ]);

                foreach ($siswaKelas as $siswa) {
                    $status = $this->randomStatusAbsensi();

                    DetailAbsensi::create([
                        'sesi_absensi_id' => $sesi->id,
                        'siswa_id'        => $siswa->id,
                        'status'          => $status,
                        'keterangan'      => $status === 'A' ? 'Tidak hadir' : null,
                    ]);
                }
            }
        }
    }

    /**
     * Random status absensi, tapi mayoritas Hadir
     */
    protected function randomStatusAbsensi(): string
    {
        // probabilitas kasar: 70% H, 10% I, 5% S, 10% A, 5% T
        $rand = rand(1, 100);

        if ($rand <= 70) return 'H';
        if ($rand <= 80) return 'I';
        if ($rand <= 85) return 'S';
        if ($rand <= 95) return 'A';
        return 'T';
    }
}