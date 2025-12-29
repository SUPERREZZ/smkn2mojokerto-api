<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffKeuangan
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Unauthenticated.');
        }

        // role bisa Enum atau string
        $role = $user->role instanceof Role
            ? $user->role->value
            : $user->role;

        // ganti jenis_staff -> staff_type
        if ($role !== 'staff' || $user->staff_type !== 'keuangan') {
            abort(403, 'Hanya staff keuangan yang dapat mengakses endpoint ini.');
        }

        return $next($request);
    }
}