<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffAkademik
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

        // kolom di DB: staff_type
        if ($role !== 'staff' || $user->staff_type !== 'akademik') {
            abort(403, 'Hanya staff akademik yang dapat mengakses endpoint ini.');
        }

        return $next($request);
    }
}