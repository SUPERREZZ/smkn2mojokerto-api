<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class AdminUserService
{
    public function getList(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = User::query();

        if (! empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (! empty($filters['staff_type'])) {
            $query->where('staff_type', $filters['staff_type']);
        }

        if (! empty($filters['status_akun'])) {
            $query->where('status_akun', $filters['status_akun']);
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return $query
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function create(array $data): User
    {
        $payload = [
            'name'        => $data['name'],
            'email'       => $data['email'],
            'role'        => $data['role'],
            'staff_type'  => $data['staff_type'] ?? null,
            'status_akun' => $data['status_akun'] ?? 'aktif',
            'phone'       => $data['no_hp'] ?? null,
            'password'    => Hash::make($data['password']),
        ];

        return User::create($payload);
    }

    public function update(User $user, array $data): User
    {
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return $user;
    }

    public function toggleStatus(User $user): User
    {
        $user->status_akun = $user->status_akun === 'aktif' ? 'nonaktif' : 'aktif';
        $user->save();

        return $user;
    }

    public function resetPassword(User $user, string $newPassword = 'password123'): User
    {
        $user->password = Hash::make($newPassword);
        $user->save();

        return $user;
    }
}