<?php

namespace App\Services;

use App\Models\PembayaranSpp;

class StaffPembayaranSppService
{
    public function getList(array $filters, int $perPage = 15)
    {
        $q = PembayaranSpp::query()
            ->with([
                'tagihan.siswa.kelas', 
                'tagihan',
                'staff',
            ])
            ->latest('tanggal_bayar')
            ->latest('id');

        if (!empty($filters['metode'])) {
            $q->where('metode', $filters['metode']);
        }

        if (!empty($filters['kelas_id'])) {
            $kelasId = (int) $filters['kelas_id'];
            $q->whereHas('tagihan.siswa', fn($sq) => $sq->where('kelas_id', $kelasId));
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $q->whereHas('tagihan.siswa', function ($sq) use ($search) {
                $sq->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['bulan'])) {
            $bulan = (int) $filters['bulan'];
            $q->whereHas('tagihan', fn($tq) => $tq->where('bulan', $bulan));
        }

        if (!empty($filters['tahun'])) {
            $tahun = (int) $filters['tahun'];
            $q->whereHas('tagihan', fn($tq) => $tq->where('tahun', $tahun));
        }

        if (!empty($filters['tanggal_from'])) {
            $q->whereDate('tanggal_bayar', '>=', $filters['tanggal_from']);
        }

        if (!empty($filters['tanggal_to'])) {
            $q->whereDate('tanggal_bayar', '<=', $filters['tanggal_to']);
        }

        return $q->paginate($perPage);
    }
}
