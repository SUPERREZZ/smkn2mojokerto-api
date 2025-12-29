<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Enums\AccountStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;

/**
 * @OA\Tag(
 *     name="Admin - Users",
 *     description="Manajemen data pengguna oleh admin (CRUD, toggle status, reset password)."
 * )
 */
class UserController extends Controller
{
    /**
     * GET /api/v1/admin/users
     *
     * @OA\Get(
     *     path="/admin/users",
     *     tags={"Admin - Users"},
     *     summary="Daftar user",
     *     description="Mengambil daftar user dengan filter role, staff_type, status_akun, dan search. Hasil berupa data paginated.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="role",
     *         in="query",
     *         description="Filter berdasarkan role (admin, staff, guru, orang_tua)",
     *         required=false,
     *         @OA\Schema(type="string", example="staff")
     *     ),
     *     @OA\Parameter(
     *         name="staff_type",
     *         in="query",
     *         description="Filter berdasarkan staff_type (akademik, keuangan)",
     *         required=false,
     *         @OA\Schema(type="string", example="keuangan")
     *     ),
     *     @OA\Parameter(
     *         name="status_akun",
     *         in="query",
     *         description="Filter berdasarkan status akun (aktif, nonaktif)",
     *         required=false,
     *         @OA\Schema(type="string", example="aktif")
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Pencarian nama atau email",
     *         required=false,
     *         @OA\Schema(type="string", example="admin")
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
     *         description="Berhasil mengambil daftar user",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(ref="#/components/schemas/User")
     *             ),
     *             @OA\Property(
     *                 property="meta",
     *                 ref="#/components/schemas/PaginatedMeta"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan admin"
     *     )
     * )
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($staffType = $request->query('staff_type')) {
            $query->where('staff_type', $staffType);
        }

        if ($status = $request->query('status_akun')) {
            $query->where('status_akun', $status);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $perPage = (int) $request->query('per_page', 20);

        $users = $query->orderBy('id', 'asc')->paginate($perPage);

        return response()->json([
            'data' => UserResource::collection($users)->resolve(),
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
                'per_page'     => $users->perPage(),
                'total'        => $users->total(),
            ],
        ]);
    }

    /**
     * POST /api/v1/admin/users
     *
     * @OA\Post(
     *     path="/admin/users",
     *     tags={"Admin - Users"},
     *     summary="Membuat user baru",
     *     description="Menambahkan user baru (admin, staff, guru, orang_tua). Diakses oleh admin.",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","email","password","role"},
     *             @OA\Property(property="name", type="string", example="Staff Keuangan 1"),
     *             @OA\Property(property="email", type="string", format="email", example="staff.keuangan@eschool.test"),
     *             @OA\Property(property="password", type="string", format="password", example="password123"),
     *             @OA\Property(property="role", type="string", example="staff"),
     *             @OA\Property(property="staff_type", type="string", nullable=true, example="keuangan"),
     *             @OA\Property(property="status_akun", type="string", nullable=true, example="aktif"),
     *             @OA\Property(property="no_hp", type="string", nullable=true, example="081234567890")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="User berhasil dibuat",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 ref="#/components/schemas/User"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan admin"
     *     )
     * )
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $data['phone'] = $data['no_hp'] ?? null;
        unset($data['no_hp']);

        if (! isset($data['status_akun'])) {
            $data['status_akun'] = 'aktif';
        }

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        return response()->json([
            'data' => new UserResource($user),
        ], 201);
    }

    /**
     * GET /api/v1/admin/users/{user}
     *
     * @OA\Get(
     *     path="/admin/users/{user}",
     *     tags={"Admin - Users"},
     *     summary="Detail user",
     *     description="Mengambil detail satu user berdasarkan ID.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="user",
     *         in="path",
     *         required=true,
     *         description="ID user",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil mengambil detail user",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 ref="#/components/schemas/User"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan admin"
     *     )
     * )
     */
    public function show(User $user)
    {
        return response()->json([
            'data' => new UserResource($user),
        ]);
    }

    /**
     * PUT/PATCH /api/v1/admin/users/{user}
     *
     * @OA\Put(
     *     path="/admin/users/{user}",
     *     tags={"Admin - Users"},
     *     summary="Memperbarui user",
     *     description="Memperbarui data user. Diakses oleh admin.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="user",
     *         in="path",
     *         required=true,
     *         description="ID user",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Staff Keuangan 1 Update"),
     *             @OA\Property(property="email", type="string", format="email", example="staff.keuangan@eschool.test"),
     *             @OA\Property(property="password", type="string", format="password", nullable=true, example="password123"),
     *             @OA\Property(property="role", type="string", example="staff"),
     *             @OA\Property(property="staff_type", type="string", nullable=true, example="keuangan"),
     *             @OA\Property(property="status_akun", type="string", nullable=true, example="aktif"),
     *             @OA\Property(property="no_hp", type="string", nullable=true, example="081234567890")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User berhasil diperbarui",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 ref="#/components/schemas/User"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan admin"
     *     )
     * )
     *
     * @OA\Patch(
     *     path="/admin/users/{user}",
     *     tags={"Admin - Users"},
     *     summary="Memperbarui user (parsial)",
     *     description="Memperbarui sebagian data user. Diakses oleh admin.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="user",
     *         in="path",
     *         required=true,
     *         description="ID user",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Staff Keuangan 1 Update"),
     *             @OA\Property(property="email", type="string", format="email", example="staff.keuangan@eschool.test"),
     *             @OA\Property(property="password", type="string", format="password", nullable=true, example="password123"),
     *             @OA\Property(property="role", type="string", example="staff"),
     *             @OA\Property(property="staff_type", type="string", nullable=true, example="keuangan"),
     *             @OA\Property(property="status_akun", type="string", nullable=true, example="aktif"),
     *             @OA\Property(property="no_hp", type="string", nullable=true, example="081234567890")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User berhasil diperbarui",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="data",
     *                 ref="#/components/schemas/User"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validasi gagal"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan admin"
     *     )
     * )
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        if (array_key_exists('no_hp', $data)) {
            $data['phone'] = $data['no_hp'];
            unset($data['no_hp']);
        }

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->fill($data);
        $user->save();

        return response()->json([
            'data' => new UserResource($user),
        ]);
    }

    /**
     * DELETE /api/v1/admin/users/{user}
     *
     * @OA\Delete(
     *     path="/admin/users/{user}",
     *     tags={"Admin - Users"},
     *     summary="Menghapus user",
     *     description="Menghapus user berdasarkan ID. Diakses oleh admin.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="user",
     *         in="path",
     *         required=true,
     *         description="ID user",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="User berhasil dihapus",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="User berhasil dihapus")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan admin"
     *     )
     * )
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'message' => 'User berhasil dihapus',
        ], 200);
    }

    /**
     * POST /api/v1/admin/users/{user}/toggle-status
     *
     * @OA\Post(
     *     path="/admin/users/{user}/toggle-status",
     *     tags={"Admin - Users"},
     *     summary="Toggle status akun user",
     *     description="Mengubah status_akun user dari aktif → nonaktif atau sebaliknya.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="user",
     *         in="path",
     *         required=true,
     *         description="ID user",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Status akun berhasil diubah",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Status akun berhasil diubah"),
     *             @OA\Property(
     *                 property="data",
     *                 ref="#/components/schemas/User"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan admin"
     *     )
     * )
     */
    public function toggleStatus(User $user)
    {
        $current = $user->status_akun instanceof AccountStatus
            ? $user->status_akun->value
            : $user->status_akun;

        $new = $current === 'aktif'
            ? 'nonaktif'
            : 'aktif';

        $user->status_akun = $new;
        $user->save();

        return response()->json([
            'message' => 'Status akun berhasil diubah',
            'data'    => new UserResource($user->fresh()),
        ]);
    }

    /**
     * POST /api/v1/admin/users/{user}/reset-password
     *
     * @OA\Post(
     *     path="/admin/users/{user}/reset-password",
     *     tags={"Admin - Users"},
     *     summary="Reset password user",
     *     description="Mereset password user ke nilai default (misalnya password123). Diakses oleh admin.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="user",
     *         in="path",
     *         required=true,
     *         description="ID user",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Password user berhasil di-reset",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Password user berhasil di-reset")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="User tidak ditemukan"
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi atau bukan admin"
     *     )
     * )
     */
    public function resetPassword(User $user)
    {
        $defaultPassword = 'password123';

        $user->password = Hash::make($defaultPassword);
        $user->save();

        return response()->json([
            'message' => 'Password user berhasil di-reset',
        ]);
    }
}
