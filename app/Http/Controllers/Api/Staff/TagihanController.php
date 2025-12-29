<?php

namespace App\Http\Controllers\Api\Staff;

use App\Models\TagihanSpp;
use Illuminate\Http\Request;
use App\Models\PembayaranSpp;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Services\StaffTagihanService;
use App\Http\Resources\TagihanSppResource;
use App\Services\StaffPembayaranSppService;
use App\Http\Resources\PembayaranSppResource;
use App\Http\Requests\Staff\BayarTagihanRequest;
use App\Http\Requests\Staff\FilterTagihanRequest;
use App\Http\Resources\PembayaranSppListResource;
use App\Http\Requests\Staff\FilterPembayaranSppRequest;

/**
 * @OA\Tag(
 *     name="Staff Keuangan - Tagihan SPP",
 *     description="Endpoint untuk staff keuangan dalam mengelola ringkasan, daftar, dan pembayaran tagihan SPP."
 * )
 */
class TagihanController extends Controller
{
    public function __construct(
        protected StaffTagihanService $service,
        protected StaffPembayaranSppService $service2
    ) {}

    /**
     * @OA\Get(
     *     path="/staff/tagihan-ringkasan",
     *     tags={"Staff Keuangan - Tagihan SPP"},
     *     summary="Ringkasan tagihan SPP",
     *     description="Menampilkan ringkasan total tagihan, total nominal, dan jumlah tagihan berdasarkan status (belum_bayar, sebagian, lunas). Filter mengikuti FilterTagihanRequest.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="kelas_id",
     *         in="query",
     *         description="Filter berdasarkan ID kelas",
     *         required=false,
     *         @OA\Schema(type="integer", example=3)
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="Status tagihan (belum_bayar, sebagian, lunas)",
     *         required=false,
     *         @OA\Schema(type="string", example="belum_bayar")
     *     ),
     *     @OA\Parameter(
     *         name="bulan",
     *         in="query",
     *         description="Bulan tagihan (1-12)",
     *         required=false,
     *         @OA\Schema(type="integer", example=7)
     *     ),
     *     @OA\Parameter(
     *         name="tahun",
     *         in="query",
     *         description="Tahun tagihan (2000-2100)",
     *         required=false,
     *         @OA\Schema(type="integer", example=2025)
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Pencarian nama / NIS siswa",
     *         required=false,
     *         @OA\Schema(type="string", example="Budi")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil mengambil ringkasan tagihan",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="filters",
     *                 type="object",
     *                 description="Filter yang diterapkan"
     *             ),
     *             @OA\Property(
     *                 property="ringkasan",
     *                 ref="#/components/schemas/RingkasanTagihanSpp"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan staff keuangan"
     *     )
     * )
     */
    public function ringkasan(FilterTagihanRequest $request): JsonResponse
    {
        $filters = $request->validated();

        $data = $this->service->getRingkasan($filters);

        return response()->json([
            'filters'   => $filters,
            'ringkasan' => $data,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/staff/tagihan-per-siswa",
     *     tags={"Staff Keuangan - Tagihan SPP"},
     *     summary="Ringkasan tagihan SPP per siswa (untuk layar pembayaran staff)",
     *     description="Menampilkan per siswa: data siswa, total bulan belum lunas, total tunggakan (Rp), dan rincian bulan apa saja yang belum/lunas. Filter sama seperti daftar tagihan.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="kelas_id",
     *         in="query",
     *         description="Filter berdasarkan ID kelas",
     *         required=false,
     *         @OA\Schema(type="integer", example=3)
     *     ),
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="Status tagihan (belum_bayar, sebagian, lunas). Biasanya diabaikan karena fokus ke tunggakan.",
     *         required=false,
     *         @OA\Schema(type="string", example="belum_bayar")
     *     ),
     *     @OA\Parameter(
     *         name="bulan",
     *         in="query",
     *         description="Filter bulan tagihan (1-12)",
     *         required=false,
     *         @OA\Schema(type="integer", example=7)
     *     ),
     *     @OA\Parameter(
     *         name="tahun",
     *         in="query",
     *         description="Filter tahun tagihan (2000-2100)",
     *         required=false,
     *         @OA\Schema(type="integer", example=2025)
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Pencarian nama / NIS siswa",
     *         required=false,
     *         @OA\Schema(type="string", example="Budi")
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Halaman paginasi",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Jumlah siswa per halaman (default 15)",
     *         required=false,
     *         @OA\Schema(type="integer", example=15)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil mengambil ringkasan per siswa"
     *     )
     * )
     */
    public function ringkasanPerSiswa(FilterTagihanRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $perPage = (int) ($filters['per_page'] ?? 15);

        $paginator = $this->service->getRingkasanPerSiswa($filters, $perPage);

        return response()->json([
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }


    /**
     * @OA\Post(
     *     path="/staff/siswa/{siswa}/bayar-spp",
     *     tags={"Staff Keuangan - Tagihan SPP"},
     *     summary="Mencatat pembayaran LUMPSUM untuk seluruh tagihan SPP milik satu siswa",
     *     description="Menerima satu jumlah_bayar (misal 500.000) dan otomatis membayar tagihan SPP siswa tersebut mulai dari bulan tertua sampai uang habis. Cocok untuk pembayaran offline oleh wali siswa.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="siswa",
     *         in="path",
     *         required=true,
     *         description="ID siswa yang akan dibayarkan SPP-nya",
     *         @OA\Schema(type="integer", example=10)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"jumlah_bayar","metode"},
     *             @OA\Property(property="jumlah_bayar", type="integer", example=500000, description="Total uang yang dibayarkan wali siswa"),
     *             @OA\Property(property="metode", type="string", example="cash", description="cash, transfer, atau qris"),
     *             @OA\Property(property="tanggal_bayar", type="string", format="date", nullable=true, example="2025-07-20"),
     *             @OA\Property(property="catatan", type="string", nullable=true, example="Bayar tunggakan s.d Oktober"),
     *             @OA\Property(property="bukti_url", type="string", nullable=true, example="https://storage.example.com/bukti/xxx.png")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Pembayaran lumpsum berhasil dicatat"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan staff keuangan"
     *     )
     * )
     */
    public function bayarUntukSiswa(
        BayarTagihanRequest $request,
        int $siswa
    ): JsonResponse {
        $staff = $request->user();

        $result = $this->service->bayarUntukSiswa(
            $siswa,
            $request->validated(),
            $staff
        );

        return response()->json([
            'message'             => 'Pembayaran berhasil dicatat',
            'tagihan_terpengaruh' => TagihanSppResource::collection($result['tagihan']),
            'pembayaran'          => PembayaranSppResource::collection($result['pembayaran']),
            'sisa_belum_terpakai' => $result['sisa_belum_terpakai'],
        ]);
    }


    /**
     * @OA\Get(
     *   path="/staff/pembayaran-spp",
     *   tags={"Staff Keuangan - Pembayaran SPP"},
     *   summary="List riwayat pembayaran SPP",
     *   security={{"sanctum":{}}},
     *   @OA\Parameter(name="kelas_id", in="query", required=false, @OA\Schema(type="integer", example=3)),
     *   @OA\Parameter(name="metode", in="query", required=false, @OA\Schema(type="string", enum={"cash","transfer","qris"}, example="cash")),
     *   @OA\Parameter(name="bulan", in="query", required=false, @OA\Schema(type="integer", example=8, minimum=1, maximum=12)),
     *   @OA\Parameter(name="tahun", in="query", required=false, @OA\Schema(type="integer", example=2025)),
     *   @OA\Parameter(name="search", in="query", required=false, @OA\Schema(type="string", example="Budi")),
     *   @OA\Parameter(name="tanggal_from", in="query", required=false, @OA\Schema(type="string", format="date", example="2025-08-01")),
     *   @OA\Parameter(name="tanggal_to", in="query", required=false, @OA\Schema(type="string", format="date", example="2025-08-31")),
     *   @OA\Parameter(name="page", in="query", required=false, @OA\Schema(type="integer", example=1)),
     *   @OA\Parameter(name="per_page", in="query", required=false, @OA\Schema(type="integer", example=15)),
     *   @OA\Response(response=200, description="Berhasil mengambil riwayat pembayaran"),
     *   @OA\Response(response=401, description="Unauthorized"),
     *   @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function index(FilterPembayaranSppRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $perPage = (int) ($filters['per_page'] ?? 15);

        $paginator = $this->service2->getList($filters, $perPage);

        return response()->json([
            'data' => PembayaranSppListResource::collection($paginator->items()),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }

    /**
     * @OA\Get(
     *   path="/staff/pembayaran-spp/{pembayaran}/struk.pdf",
     *   tags={"Staff Keuangan - Pembayaran SPP"},
     *   summary="Download/preview struk pembayaran SPP (PDF)",
     *   security={{"sanctum":{}}},
     *   @OA\Parameter(name="pembayaran", in="path", required=true, @OA\Schema(type="integer", example=123)),
     *   @OA\Parameter(name="disposition", in="query", required=false, @OA\Schema(type="string", enum={"inline","attachment"}, default="attachment")),
     *   @OA\Response(
     *     response=200,
     *     description="File PDF struk",
     *     @OA\MediaType(mediaType="application/pdf", @OA\Schema(type="string", format="binary"))
     *   ),
     *   @OA\Response(response=401, description="Unauthorized"),
     *   @OA\Response(response=403, description="Forbidden"),
     *   @OA\Response(response=404, description="Not found")
     * )
     */
    public function strukPdf(FilterPembayaranSppRequest $request, PembayaranSpp $pembayaran)
    {
        $disposition = $request->validated()['disposition'] ?? 'attachment';

        // Karena pembayaran_spp tidak punya siswa_id:
        // siswa diambil dari tagihan -> siswa -> kelas
        $pembayaran->load([
            'tagihan.siswa.kelas',
            'tagihan',
            'staff',
        ]);

        // Optional: kalau data rusak (tagihan missing), lebih jelas error-nya
        if (!$pembayaran->tagihan) {
            abort(422, 'Data pembayaran tidak valid: tagihan tidak ditemukan.');
        }

        $dompdf = Pdf::loadView('pdf.struk_spp', [
            'p' => $pembayaran,
        ])->setPaper('a4', 'portrait');

        $filename = "struk-spp-{$pembayaran->id}.pdf";

        if ($disposition === 'inline') {
            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => "inline; filename=\"{$filename}\"",
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]);
        }

        return $dompdf->download($filename);
    }
}
