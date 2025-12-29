<?php

namespace App\Services;

use App\Models\JadwalPelajaran;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class StaffJadwalService
{
    protected function buildQuery(array $filters = [])
    {
        $query = JadwalPelajaran::query()
            ->with([
                'penugasanMengajar.kelas',
                'penugasanMengajar.guru',
                'penugasanMengajar.mataPelajaran',
            ]);

        if (! empty($filters['kelas_id'])) {
            $query->whereHas('penugasanMengajar', function ($q) use ($filters) {
                $q->where('kelas_id', $filters['kelas_id']);
            });
        }

        if (! empty($filters['guru_id'])) {
            $query->whereHas('penugasanMengajar', function ($q) use ($filters) {
                $q->where('guru_id', $filters['guru_id']);
            });
        }

        // 🔧 di sini: pakai mapel_id, bukan mata_pelajaran_id
        if (! empty($filters['mata_pelajaran_id'])) {
            $query->whereHas('penugasanMengajar', function ($q) use ($filters) {
                $q->where('mapel_id', $filters['mata_pelajaran_id']);
            });
        }

        if (! empty($filters['hari'])) {
            $query->where('hari', $filters['hari']);
        }

        return $query;
    }

    public function getList(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $this->buildQuery($filters)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate($perPage);
    }

    public function create(array $data): JadwalPelajaran
    {
        return JadwalPelajaran::create($data);
    }

    public function update(JadwalPelajaran $jadwal, array $data): JadwalPelajaran
    {
        $jadwal->update($data);

        return $jadwal;
    }

    public function delete(JadwalPelajaran $jadwal): void
    {
        $jadwal->delete();
    }
}