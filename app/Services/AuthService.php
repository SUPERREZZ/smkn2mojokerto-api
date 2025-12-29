<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Proses login dan hasilkan token + user model.
     *
     * @param  array{email:string,password:string,device_name?:string}  $credentials
     * @return array{token:string,user:\App\Models\User}
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(array $credentials): array
    {
        /** @var \App\Models\User|null $user */
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }

        // Check status akun jika ada kolom status_akun
        $rawAttributes = $user->getAttributes();

        if (array_key_exists('status_akun', $rawAttributes)) {
            // karena kita pakai cast enum, $user->status_akun adalah AccountStatus
            if (
                $user->status_akun instanceof AccountStatus
                && $user->status_akun !== AccountStatus::AKTIF
            ) {
                throw ValidationException::withMessages([
                    'email' => ['Akun tidak aktif, silakan hubungi admin.'],
                ]);
            }
        }

        $deviceName = $credentials['device_name'] ?? 'unknown';

        // Kalau mau 1 token per device name, bisa bersihkan dulu:
        // $user->tokens()->where('name', $deviceName)->delete();

        $token = $user->createToken($deviceName)->plainTextToken;

        return [
            'token' => $token,
            'user'  => $user,
        ];
    }

    /**
     * Logout dari token saat ini.
     */
    public function logoutCurrentToken(User $user): void
    {
        $token = $user->tokenable()->currentAccessToken();
        if ($token) {
            $token->delete();
        }
    }

    /**
     * Logout dari semua perangkat (hapus semua token).
     */
    public function logoutAllTokens(User $user): void
    {
        $user->tokens()->delete();
    }
}
