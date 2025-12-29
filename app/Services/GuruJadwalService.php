<?php

namespace App\Services;

use App\Models\JadwalPelajaran;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use App\Models\User;

class GuruJadwalService
{
    public function getJadwalGuru(User $guru, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = JadwalPelajaran::query()
            ->with([
                'penugasanMengajar.kelas',
                'penugasanMengajar.guru',
                'penugasanMengajar.mataPelajaran',
            ])
            ->whereHas('penugasanMengajar', function ($q) use ($guru) {
                $q->where('guru_id', $guru->id);
            });

        if (! empty($filters['hari'])) {
            $query->where('hari', $filters['hari']);
        }

        return $query
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate($perPage);
    }

    /**
     * Jadwal hari ini berdasarkan day-of-week sekarang.
     */
    public function getJadwalHariIni(User $guru, int $perPage = 50): LengthAwarePaginator
    {
        $today = Carbon::today();

        // mapping Carbon::dayOfWeek (0 = Minggu) ke string di DB
        $map = [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
        ];

        $dow = $today->dayOfWeek;
        $hari = $map[$dow] ?? null;

        $query = JadwalPelajaran::query()
            ->with([
                'penugasanMengajar.kelas',
                'penugasanMengajar.guru',
                'penugasanMengajar.mataPelajaran',
            ])
            ->whereHas('penugasanMengajar', function ($q) use ($guru) {
                $q->where('guru_id', $guru->id);
            });

        if ($hari) {
            $query->where('hari', $hari);
        } else {
            // kalau Minggu (atau hari di luar mapping), kembalikan kosong
            $query->whereRaw('1 = 0');
        }

        return $query
            ->orderBy('jam_mulai')
            ->paginate($perPage);
    }
}