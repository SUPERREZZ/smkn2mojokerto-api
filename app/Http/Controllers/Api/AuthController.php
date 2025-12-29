<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;



/**
 * @OA\Tag(
 *     name="Auth",
 *     description="Autentikasi pengguna (login, profil, logout)."
 * )
 */

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
    ) {}

       /**
     * @OA\Post(
     *     path="/login",
     *     tags={"Auth"},
     *     summary="Login",
     *     description="Login menggunakan email dan password. Mengembalikan token Sanctum dan data user.",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email","password"},
     *             @OA\Property(property="email", type="string", format="email", example="admin@eschool.test"),
     *             @OA\Property(property="password", type="string", format="password", example="password123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil login",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Login berhasil"),
     *             @OA\Property(property="token", type="string", example="1|K0t0K3N5anCtUmT0kEn"),
     *             @OA\Property(
     *                 property="user",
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
     *         description="Email atau password salah"
     *     )
     * )
     */

    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated());

        return response()->json([
            'message' => 'Login berhasil',
            'token'   => $result['token'],
            'user'    => new UserResource($result['user']),
        ]);
    }

        /**
     * @OA\Get(
     *     path="/me",
     *     tags={"Auth"},
     *     summary="Profil user saat ini",
     *     description="Mengembalikan data user berdasarkan token Sanctum yang aktif.",
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil mengambil data user",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="user",
     *                 ref="#/components/schemas/User"
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi"
     *     )
     * )
     */

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($request->user()),
        ]);
    }

        /**
     * @OA\Post(
     *     path="/logout",
     *     tags={"Auth"},
     *     summary="Logout dari perangkat saat ini",
     *     description="Menghapus token Sanctum yang digunakan pada request ini.",
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil logout",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Logout berhasil")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi"
     *     )
     * )
     */

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        $this->authService->logoutCurrentToken($user);

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }



        /**
     * @OA\Post(
     *     path="/logout-all",
     *     tags={"Auth"},
     *     summary="Logout dari semua perangkat",
     *     description="Menghapus semua token Sanctum milik user yang sedang login.",
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Berhasil logout dari semua perangkat",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Logout dari semua perangkat berhasil")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Tidak terautentikasi"
     *     )
     * )
     */

    public function logoutAll(Request $request): JsonResponse
    {
        $user = $request->user();

        $this->authService->logoutAllTokens($user);

        return response()->json([
            'message' => 'Logout dari semua perangkat berhasil',
        ]);
    }
}
