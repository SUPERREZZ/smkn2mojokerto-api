<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use App\Http\Middleware\EnsureStaffAkademik;
use App\Http\Middleware\EnsureStaffKeuangan;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\AuthenticationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => CheckRole::class,
            'staff.keuangan' => EnsureStaffKeuangan::class,
            'staff.akademik'  => EnsureStaffAkademik::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 🔹 1) Validasi (FormRequest, validator) → JSON rapi untuk API
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Validasi gagal',
                    'errors'  => $e->errors(),
                ], $e->status);
            }
        });

        // 🔹 2) Belum login / token invalid → JANGAN redirect ke route login
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }
        });

        // 🔹 3) HTTP error standar (404, 403, dll) → JSON untuk API
        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage() ?: 'HTTP error',
                ], $e->getStatusCode());
            }
        });

        // 🔹 4) Fallback error lain → 500 JSON untuk API
        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Terjadi kesalahan pada server.',
                    'error'   => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }
        });
    })->create();
