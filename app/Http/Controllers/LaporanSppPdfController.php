<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\TagihanSpp;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * @OA\Tag(
 *     name="Staff Keuangan - Laporan SPP (PDF)",
 *     description="Endpoint untuk staff keuangan mengunduh/preview laporan SPP berbentuk PDF (bisa inline untuk preview di frontend)."
 * )
 */
class LaporanSppPdfController
{
    /**
     * @OA\Get(
     *   path="/staff/keuangan/laporan-spp.pdf",
     *   tags={"Staff Keuangan - Laporan SPP (PDF)"},
     *   summary="Unduh/preview PDF laporan SPP per kelas (maks 2 kelas)",
     *   description="Menghasilkan file PDF laporan SPP. Gunakan disposition=inline untuk preview di frontend dan disposition=attachment untuk download.",
     *   security={{"sanctum":{}}},
     *   @OA\Parameter(
     *     name="kelas_ids[]",
     *     in="query",
     *     required=true,
     *     description="ID kelas (array, minimal 1 dan maksimal 2). Contoh: ?kelas_ids[]=1&kelas_ids[]=2",
     *     @OA\Schema(
     *       type="array",
     *       maxItems=2,
     *       minItems=1,
     *       @OA\Items(type="integer", example=3)
     *     )
     *   ),
     *   @OA\Parameter(
     *     name="periode_from",
     *     in="query",
     *     required=true,
     *     description="Periode awal format YYYY-MM",
     *     @OA\Schema(type="string", example="2025-08")
     *   ),
     *   @OA\Parameter(
     *     name="periode_to",
     *     in="query",
     *     required=true,
     *     description="Periode akhir format YYYY-MM",
     *     @OA\Schema(type="string", example="2025-12")
     *   ),
     *   @OA\Parameter(
     *     name="disposition",
     *     in="query",
     *     required=false,
     *     description="inline untuk preview, attachment untuk download. Default attachment.",
     *     @OA\Schema(type="string", enum={"inline","attachment"}, default="attachment", example="inline")
     *   ),
     *   @OA\Response(
     *     response=200,
     *     description="File PDF laporan SPP",
     *     @OA\MediaType(
     *       mediaType="application/pdf",
     *       @OA\Schema(type="string", format="binary")
     *     )
     *   ),
     *   @OA\Response(response=401, description="Tidak terautentikasi / bukan staff keuangan"),
     *   @OA\Response(response=403, description="Forbidden"),
     *   @OA\Response(response=422, description="Validasi gagal")
     * )
     */
    public function download(Request $request)
    {
        $data = $request->validate([
            'kelas_ids' => ['required', 'array', 'min:1', 'max:2'],
            'kelas_ids.*' => ['integer', 'exists:kelas,id'],
            'periode_from' => ['required', 'date_format:Y-m'],
            'periode_to' => ['required', 'date_format:Y-m', 'after_or_equal:periode_from'],
            'disposition' => ['nullable', 'in:inline,attachment'],
        ]);

        $kelasIds = $data['kelas_ids'];
        $from = $data['periode_from']; // contoh: 2025-08
        $to = $data['periode_to'];     // contoh: 2025-12
        $disposition = $data['disposition'] ?? 'attachment';

        // bulan untuk header + key = ["2025-08", "2025-09", ...]
        $months = $this->monthsBetweenYm($from, $to);

        $siswas = Siswa::with('kelas')
            ->whereIn('kelas_id', $kelasIds)
            ->orderBy('kelas_id')
            ->orderBy('nama')
            ->get();

        // Karena DB: tahun int + bulan int, pakai range (tahun*100+bulan)
        $startKey = (int) str_replace('-', '', $from); // 202508
        $endKey   = (int) str_replace('-', '', $to);   // 202512

        $tagihans = TagihanSpp::whereIn('siswa_id', $siswas->pluck('id'))
            ->whereRaw('(tahun * 100 + bulan) BETWEEN ? AND ?', [$startKey, $endKey])
            ->get()
            ->groupBy(function ($t) {
                $ym = $t->tahun . '-' . str_pad((int) $t->bulan, 2, '0', STR_PAD_LEFT);
                return $t->siswa_id . '|' . $ym;
            });

        $rows = $siswas->map(function ($s) use ($months, $tagihans) {
            $perBulan = [];
            $totalBayar = 0;
            $totalTunggak = 0;

            foreach ($months as $ym) {
                $key = $s->id . '|' . $ym;
                $t = $tagihans->get($key)?->first();

                $status = $t?->status ?? 'BELUM ADA TAGIHAN';
                $nominal = (int) ($t?->nominal ?? 0);

                if ($status === 'lunas') $totalBayar += $nominal;
                if (in_array($status, ['belum_bayar', 'sebagian'], true)) $totalTunggak += $nominal;

                $perBulan[] = [
                    'bulan' => $ym,
                    'status' => $status,
                    'nominal' => $nominal,
                ];
            }

            return [
                'nis' => $s->nis,
                'nama' => $s->nama,
                'kelas' => $s->kelas->nama_kelas ?? '-',
                'per_bulan' => $perBulan,
                'total_bayar' => $totalBayar,
                'total_tunggak' => $totalTunggak,
            ];
        });

        $dompdf = Pdf::loadView('pdf.laporan_spp_kelas', [
            'rows' => $rows,
            'months' => $months, // sekarang list "YYYY-MM"
            'periode' => [$from, $to],
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        $filename = "laporan-spp-{$from}-sd-{$to}.pdf";

        if ($disposition === 'inline') {
            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => "inline; filename=\"{$filename}\"",
                'Cache-Control' => 'no-store',
            ]);
        }

        return $dompdf->download($filename);
    }

    private function monthsBetweenYm(string $fromYm, string $toYm): array
    {
        $start = Carbon::createFromFormat('Y-m', $fromYm)->startOfMonth();
        $end   = Carbon::createFromFormat('Y-m', $toYm)->startOfMonth();

        $out = [];
        while ($start <= $end) {
            $out[] = $start->format('Y-m');
            $start->addMonth();
        }
        return $out;
    }
}
