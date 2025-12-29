<?php

namespace App\Http\Middleware;

use App\Enums\Role;
use Closure;
use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        $userRole = $user->role instanceof Role
            ? $user->role->value
            : $user->role;

        if (! in_array($userRole, $roles, true)) {
            abort(403, 'Forbidden.');
        }

        return $next($request);
    }
}
