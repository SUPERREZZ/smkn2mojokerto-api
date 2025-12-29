<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        //
    }

    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Unauthenticated.',
            ], 401);
        }

        // Kalau suatu saat kamu punya halaman login web:
        // return redirect()->guest(route('login'));

        // Untuk sekarang, balikin JSON juga biar nggak error route [login]
        return response()->json([
            'message' => 'Unauthenticated.',
        ], 401);
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $e)
    {
        if ($request->is('api/*')) {
            // Validasi: balikin JSON rapih
            if ($e instanceof ValidationException) {
                return response()->json([
                    'message' => 'Validasi gagal',
                    'errors'  => $e->errors(),
                ], $e->status);
            }

            // Belum login / token invalid
            if ($e instanceof AuthenticationException) {
                return response()->json([
                    'message' => 'Unauthenticated.',
                ], 401);
            }

            // Error HTTP standar (404, 403, 500 custom, dll)
            if ($e instanceof HttpExceptionInterface) {
                return response()->json([
                    'message' => $e->getMessage() ?: 'HTTP error',
                ], $e->getStatusCode());
            }

            // Fallback umum untuk error lain
            return response()->json([
                'message' => 'Terjadi kesalahan pada server.',
                'error'   => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }

        // Untuk request non-API pakai behavior default Laravel
        return parent::render($request, $e);
    }
}
