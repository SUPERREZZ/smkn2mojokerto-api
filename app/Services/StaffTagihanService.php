<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\User;
use App\Models\TagihanSpp;
use App\Models\PembayaranSpp;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Request as RequestFacade;

class StaffTagihanService
{
    /**
     * Query dasar tagihan + filter.
     */
    protected function buildQuery(array $filters = [])
    {
        $query = TagihanSpp::query()
            ->with(['siswa', 'kelas']);

        if (! empty($filters['kelas_id'])) {
            $query->where('kelas_id', $filters['kelas_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['bulan'])) {
            $query->where('bulan', $filters['bulan']);
        }

        if (! empty($filters['tahun'])) {
            $query->where('tahun', $filters['tahun']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    /**
     * Ringkasan tagihan (count & nominal).
     */
    public function getRingkasan(array $filters = []): array
    {
        $query = $this->buildQuery($filters);

        $totalTagihan = (clone $query)->count();
        $totalNominal = (clone $query)->sum('nominal');

        $belumBayar = (clone $query)->where('status', 'belum_bayar')->count();
        $sebagian   = (clone $query)->where('status', 'sebagian')->count();
        $lunas      = (clone $query)->where('status', 'lunas')->count();

        return [
            'total_tagihan'  => $totalTagihan,
            'total_nominal'  => $totalNominal,
            'belum_bayar'    => $belumBayar,
            'sebagian'       => $sebagian,
            'lunas'          => $lunas,
        ];
    }

    /**
     * List tagihan (paginated) dengan filter staff.
     * Cocok untuk monitoring per-tagihan (admin/staff).
     */
    public function getList(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->buildQuery($filters)
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->orderBy('id', 'desc')
            ->with(['pembayaran'])
            ->paginate($perPage);
    }

    /**
     * Ringkasan tagihan per siswa (untuk layar pembayaran staff).
     *
     * Output per item:
     * - siswa: id, nis, nama, kelas
     * - total_bulan_belum_lunas
     * - total_tunggakan
     * - tagihan_pertama_belum_lunas_id
     * - rincian_bulan: [ { tagihan_id, tahun, bulan, nominal, total_dibayar, sisa, status } ]
     */
    public function getRingkasanPerSiswa(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $baseQuery = $this->buildQuery($filters);

        $siswaIdsQuery = (clone $baseQuery)
            ->select('siswa_id')
            ->distinct();

        $page    = LengthAwarePaginator::resolveCurrentPage() ?: 1;
        $perPage = $perPage > 0 ? $perPage : 15;

        $totalSiswa = (clone $siswaIdsQuery)->count();
        $siswaIds   = (clone $siswaIdsQuery)
            ->forPage($page, $perPage)
            ->pluck('siswa_id');

        if ($siswaIds->isEmpty()) {
            return new LengthAwarePaginator([], 0, $perPage, $page, [
                'path'  => RequestFacade::url(),
                'query' => RequestFacade::query(),
            ]);
        }

        $tagihanPerSiswa = (clone $baseQuery)
            ->whereIn('siswa_id', $siswaIds)
            ->with(['siswa', 'kelas', 'pembayaran'])
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->orderBy('id')
            ->get()
            ->groupBy('siswa_id');

        $items = $tagihanPerSiswa->map(function ($tagihanList) {
            /** @var \Illuminate\Support\Collection $tagihanList */
            /** @var \App\Models\TagihanSpp $firstTagihan */
            $firstTagihan = $tagihanList->first();
            $siswa        = $firstTagihan->siswa;
            $kelas        = $firstTagihan->kelas;

            $rincianBulan = $tagihanList->map(function (TagihanSpp $tagihan) {
                /** @var \App\Models\TagihanSpp $tagihan */
                $totalDibayar = $tagihan->pembayaran->sum('jumlah_bayar');
                $sisa         = max(0, $tagihan->nominal - $totalDibayar);

                return [
                    'tagihan_id'    => $tagihan->id,
                    'tahun'         => $tagihan->tahun,
                    'bulan'         => $tagihan->bulan,
                    'nominal'       => $tagihan->nominal,
                    'total_dibayar' => $totalDibayar,
                    'sisa'          => $sisa,
                    'status'        => $tagihan->status,
                ];
            })->values();

            $totalTunggakan        = $rincianBulan->sum('sisa');
            $jumlahBulanBelumLunas = $rincianBulan->where('sisa', '>', 0)->count();

            $pertamaBelumLunas = $rincianBulan
                ->filter(fn($row) => $row['sisa'] > 0)
                ->sortBy('tahun')
                ->sortBy('bulan')
                ->first();

            return [
                'siswa' => [
                    'id'    => $siswa->id,
                    'nis'   => $siswa->nis,
                    'nama'  => $siswa->nama,
                    'kelas' => $kelas?->nama_kelas,
                ],
                'total_bulan_belum_lunas'        => $jumlahBulanBelumLunas,
                'total_tunggakan'                => $totalTunggakan,
                'tagihan_pertama_belum_lunas_id' => $pertamaBelumLunas['tagihan_id'] ?? null,
                'rincian_bulan'                  => $rincianBulan,
            ];
        })->values();

        return new LengthAwarePaginator(
            $items,
            $totalSiswa,
            $perPage,
            $page,
            [
                'path'  => RequestFacade::url(),
                'query' => RequestFacade::query(),
            ]
        );
    }

    /**
     * Catat pembayaran dan update status SATU tagihan.
     *
     * Ini behaviour lama: hanya untuk kasus khusus (bayar 1 bulan saja).
     * Mode utama untuk staf TU sekarang pakai bayarUntukSiswa().
     */
    public function bayarTagihan(
        TagihanSpp $tagihan,
        array $data,
        User $staff
    ): PembayaranSpp {
        $tanggalBayar = $data['tanggal_bayar'] ?? Carbon::today()->toDateString();

        /** @var \App\Models\PembayaranSpp $pembayaran */
        $pembayaran = PembayaranSpp::create([
            'tagihan_id'    => $tagihan->id,
            'staff_id'      => $staff->id,
            'tanggal_bayar' => $tanggalBayar,
            'jumlah_bayar'  => $data['jumlah_bayar'],
            'metode'        => $data['metode'],
            'bukti_url'     => $data['bukti_url'] ?? null,
            'catatan'       => $data['catatan'] ?? null,
        ]);

        // Hitung total pembayaran setelah transaksi ini
        $totalDibayar = $tagihan->pembayaran()->sum('jumlah_bayar');

        if ($totalDibayar >= $tagihan->nominal) {
            $tagihan->update(['status' => 'lunas']);
        } elseif ($totalDibayar > 0) {
            $tagihan->update(['status' => 'sebagian']);
        } else {
            $tagihan->update(['status' => 'belum_bayar']);
        }

        return $pembayaran;
    }

    /**
     * Bayar LUMPSUM untuk semua tagihan SPP milik satu siswa.
     *
     * Algoritma:
     * - Ambil semua tagihan siswa yang status-nya belum_bayar / sebagian
     * - Urut dari tahun & bulan paling kecil (tertua)
     * - jumlah_bayar dibagi ke tagihan-tagihan tersebut sampai uang habis
     *
     * Return:
     * - daftar pembayaran yang tercatat
     * - daftar tagihan yang status-nya berubah
     * - sisa_belum_terpakai (jika bayar > total tunggakan)
     */
    public function bayarUntukSiswa(
        int $siswaId,
        array $data,
        User $staff
    ): array {
        $tanggalBayar = $data['tanggal_bayar'] ?? Carbon::today()->toDateString();
        $jumlahBayar  = (int) $data['jumlah_bayar'];

        $pembayaranList     = [];
        $tagihanTerpengaruh = [];
        $sisaBayar          = $jumlahBayar;

        DB::transaction(function () use (
            $siswaId,
            $data,
            $staff,
            $tanggalBayar,
            &$sisaBayar,
            &$pembayaranList,
            &$tagihanTerpengaruh
        ) {
            // Ambil SEMUA tagihan siswa ini yang belum lunas, dari yang PALING LAMA
            $tagihanList = TagihanSpp::where('siswa_id', $siswaId)
                ->whereIn('status', ['belum_bayar', 'sebagian'])
                ->orderBy('tahun')  // 2023, 2024, 2025, ...
                ->orderBy('bulan')  // 1..12
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($tagihanList as $tagihan) {
                if ($sisaBayar <= 0) {
                    break;
                }

                $totalDibayarSebelum = $tagihan->pembayaran()->sum('jumlah_bayar');
                $sisaTagihan         = $tagihan->nominal - $totalDibayarSebelum;

                if ($sisaTagihan <= 0) {
                    continue; // sudah lunas
                }

                $bayarSekarang = min($sisaBayar, $sisaTagihan);

                /** @var \App\Models\PembayaranSpp $pembayaran */
                $pembayaran = PembayaranSpp::create([
                    'tagihan_id'    => $tagihan->id,
                    'staff_id'      => $staff->id,
                    'tanggal_bayar' => $tanggalBayar,
                    'jumlah_bayar'  => $bayarSekarang,
                    'metode'        => $data['metode'],
                    'bukti_url'     => $data['bukti_url'] ?? null,
                    'catatan'       => $data['catatan'] ?? null,
                ]);

                $pembayaranList[] = $pembayaran;

                $totalDibayarBaru = $totalDibayarSebelum + $bayarSekarang;

                if ($totalDibayarBaru >= $tagihan->nominal) {
                    $tagihan->status = 'lunas';
                } elseif ($totalDibayarBaru > 0) {
                    $tagihan->status = 'sebagian';
                } else {
                    $tagihan->status = 'belum_bayar';
                }

                $tagihan->save();
                $tagihanTerpengaruh[] = $tagihan->fresh();

                $sisaBayar -= $bayarSekarang;
            }
        });

        return [
            'pembayaran'          => $pembayaranList,
            'tagihan'             => $tagihanTerpengaruh,
            'sisa_belum_terpakai' => $sisaBayar,
        ];
    }
}
