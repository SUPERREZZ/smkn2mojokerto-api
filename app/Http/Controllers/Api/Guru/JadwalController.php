<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\FilterJadwalGuruRequest;
use App\Http\Resources\JadwalPelajaranResource;
use App\Services\GuruJadwalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(
 *     name="Guru - Jadwal",
 *     description="Jadwal pelajaran yang diampu oleh guru."
 * )
 */
class JadwalController extends Controller
{
    public function __construct(
        protected GuruJadwalService $service
    ) {}

    /**
     * GET /api/v1/guru/jadwal
     * Optional: ?hari=senin|selasa|...
     *
     * @OA\Get(
     *     path="/guru/jadwal",
     *     tags={"Guru - Jadwal"},
     *     summary="Daftar jadwal guru",
     *     description="Mengambil daftar jadwal pelajaran yang diampu oleh guru yang sedang login. Bisa difilter berdasarkan hari.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="hari",
     *         in="query",
     *         description="Filter berdasarkan hari (senin, selasa, dst.)",
     *         required=false,
     *         @OA\Schema(type="string", example="senin")
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Halaman paginasi (default 1)",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Jumlah data per halaman (default 50)",
     *         required=false,
     *         @OA\Schema(type="integer", example=50)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil mengambil daftar jadwal guru",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/JadwalPelajaran")
     *             ),
     *             @OA\Property(
     *                 property="meta",
     *                 ref="#/components/schemas/PaginatedMeta"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan guru"
     *     )
     * )
     */
    public function index(FilterJadwalGuruRequest $request): JsonResponse
    {
        $guru = $request->user();
        $filters = $request->validated();

        $paginator = $this->service->getJadwalGuru($guru, $filters, perPage: 50);

        return response()->json([
            'data' => JadwalPelajaranResource::collection($paginator),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }

    /**
     * GET /api/v1/guru/jadwal/hari-ini
     *
     * @OA\Get(
     *     path="/guru/jadwal/hari-ini",
     *     tags={"Guru - Jadwal"},
     *     summary="Jadwal guru hari ini",
     *     description="Mengambil jadwal pelajaran guru untuk hari ini.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Halaman paginasi (default 1)",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Jumlah data per halaman (default 50)",
     *         required=false,
     *         @OA\Schema(type="integer", example=50)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil mengambil jadwal guru hari ini",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/JadwalPelajaran")
     *             ),
     *             @OA\Property(
     *                 property="meta",
     *                 ref="#/components/schemas/PaginatedMeta"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan guru"
     *     )
     * )
     */
    public function hariIni(Request $request): JsonResponse
    {
        $guru = $request->user();

        $paginator = $this->service->getJadwalHariIni($guru, perPage: 50);

        return response()->json([
            'data' => JadwalPelajaranResource::collection($paginator),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
            ],
        ]);
    }
}
