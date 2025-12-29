<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\FilterJadwalRequest;
use App\Http\Requests\Staff\SimpanJadwalRequest;
use App\Http\Resources\JadwalPelajaranResource;
use App\Models\JadwalPelajaran;
use App\Services\StaffJadwalService;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(
 *     name="Staff Akademik - Jadwal",
 *     description="Manajemen jadwal pelajaran oleh staff akademik."
 * )
 */
class JadwalController extends Controller
{
    public function __construct(
        protected StaffJadwalService $service
    ) {}

    /**
     * GET /api/v1/staff/akademik/jadwal
     *
     * @OA\Get(
     *     path="/staff/akademik/jadwal",
     *     tags={"Staff Akademik - Jadwal"},
     *     summary="Daftar jadwal pelajaran",
     *     description="Mengambil daftar jadwal pelajaran dengan filter tertentu. Diakses oleh staff akademik.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="kelas_id",
     *         in="query",
     *         description="Filter berdasarkan ID kelas",
     *         required=false,
     *         @OA\Schema(type="integer", example=3)
     *     ),
     *     @OA\Parameter(
     *         name="hari",
     *         in="query",
     *         description="Filter berdasarkan hari (senin, selasa, dst.)",
     *         required=false,
     *         @OA\Schema(type="string", example="senin")
     *     ),
     *     @OA\Parameter(
     *         name="guru_id",
     *         in="query",
     *         description="Filter berdasarkan ID guru",
     *         required=false,
     *         @OA\Schema(type="integer", example=7)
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
     *         description="Jumlah data per halaman (default 20)",
     *         required=false,
     *         @OA\Schema(type="integer", example=20)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil mengambil daftar jadwal",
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
     *         description="Tidak terautentikasi atau bukan staff akademik"
     *     )
     * )
     */
    public function index(FilterJadwalRequest $request): JsonResponse
    {
        $filters = $request->validated();

        $paginator = $this->service->getList($filters, perPage: 20);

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
     * POST /api/v1/staff/akademik/jadwal
     *
     * @OA\Post(
     *     path="/staff/akademik/jadwal",
     *     tags={"Staff Akademik - Jadwal"},
     *     summary="Membuat jadwal pelajaran",
     *     description="Menambah jadwal pelajaran baru. Diakses oleh staff akademik.",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"penugasan_mengajar_id","hari","jam_mulai","jam_selesai"},
     *             @OA\Property(property="penugasan_mengajar_id", type="integer", example=10),
     *             @OA\Property(property="hari", type="string", example="senin"),
     *             @OA\Property(property="jam_mulai", type="string", example="07:00"),
     *             @OA\Property(property="jam_ke", type="integer", example="3"),
     *             @OA\Property(property="jam_selesai", type="string", example="08:40"),
     *             @OA\Property(property="keterangan", type="string", nullable=true, example="Jam pertama")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Jadwal berhasil dibuat",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Jadwal berhasil dibuat"),
     *             @OA\Property(
     *                 property="data",
     *                 ref="#/components/schemas/JadwalPelajaran"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan staff akademik"
     *     )
     * )
     */
    public function store(SimpanJadwalRequest $request): JsonResponse
    {
        $jadwal = $this->service->create($request->validated());

        return response()->json([
            'message' => 'Jadwal berhasil dibuat',
            'data'    => new JadwalPelajaranResource($jadwal),
        ], 201);
    }

    /**
     * PUT/PATCH /api/v1/staff/akademik/jadwal/{jadwal}
     *
     * @OA\Put(
     *     path="/staff/akademik/jadwal/{jadwal}",
     *     tags={"Staff Akademik - Jadwal"},
     *     summary="Memperbarui jadwal pelajaran",
     *     description="Memperbarui data jadwal pelajaran. Diakses oleh staff akademik.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="jadwal",
     *         in="path",
     *         required=true,
     *         description="ID jadwal pelajaran",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="penugasan_mengajar_id", type="integer", example=10),
     *             @OA\Property(property="hari", type="string", example="senin"),
     *             @OA\Property(property="jam_mulai", type="string", example="07:00"),
     *             @OA\Property(property="jam_selesai", type="string", example="08:40"),
     *             @OA\Property(property="keterangan", type="string", nullable=true, example="Jam pertama update")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Jadwal berhasil diperbarui",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Jadwal berhasil diperbarui"),
     *             @OA\Property(
     *                 property="data",
     *                 ref="#/components/schemas/JadwalPelajaran"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Jadwal tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan staff akademik"
     *     )
     * )
     *
     * @OA\Patch(
     *     path="/staff/akademik/jadwal/{jadwal}",
     *     tags={"Staff Akademik - Jadwal"},
     *     summary="Memperbarui jadwal pelajaran (parsial)",
     *     description="Memperbarui sebagian data jadwal pelajaran. Diakses oleh staff akademik.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="jadwal",
     *         in="path",
     *         required=true,
     *         description="ID jadwal pelajaran",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="penugasan_mengajar_id", type="integer", example=10),
     *             @OA\Property(property="hari", type="string", example="senin"),
     *             @OA\Property(property="jam_mulai", type="string", example="07:00"),
     *             @OA\Property(property="jam_selesai", type="string", example="08:40"),
     *             @OA\Property(property="keterangan", type="string", nullable=true, example="Jam pertama update")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Jadwal berhasil diperbarui",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Jadwal berhasil diperbarui"),
     *             @OA\Property(
     *                 property="data",
     *                 ref="#/components/schemas/JadwalPelajaran"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Jadwal tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan staff akademik"
     *     )
     * )
     */
    public function update(SimpanJadwalRequest $request, JadwalPelajaran $jadwal): JsonResponse
    {
        $jadwal = $this->service->update($jadwal, $request->validated());

        return response()->json([
            'message' => 'Jadwal berhasil diperbarui',
            'data'    => new JadwalPelajaranResource($jadwal),
        ]);
    }

    /**
     * DELETE /api/v1/staff/akademik/jadwal/{jadwal}
     *
     * @OA\Delete(
     *     path="/staff/akademik/jadwal/{jadwal}",
     *     tags={"Staff Akademik - Jadwal"},
     *     summary="Menghapus jadwal pelajaran",
     *     description="Menghapus satu jadwal pelajaran. Diakses oleh staff akademik.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="jadwal",
     *         in="path",
     *         required=true,
     *         description="ID jadwal pelajaran",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Jadwal berhasil dihapus",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Jadwal berhasil dihapus")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Jadwal tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan staff akademik"
     *     )
     * )
     */
    public function destroy(JadwalPelajaran $jadwal): JsonResponse
    {
        $this->service->delete($jadwal);

        return response()->json([
            'message' => 'Jadwal berhasil dihapus',
        ]);
    }
}
