<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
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
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $exception)
    {
        // ============= DATABASE ERROR =============
        if ($exception instanceof QueryException) {
            // Error foreign key constraint
            if (str_contains($exception->getMessage(), 'foreign key constraint')) {
                return back()->with('error', '❌ Data tidak dapat dihapus karena masih terhubung dengan data lain.');
            }
            
            // Error duplicate entry
            if (str_contains($exception->getMessage(), 'Duplicate entry')) {
                return back()->with('error', '❌ Data sudah ada. Silakan gunakan data yang berbeda.');
            }
            
            // Error umum database
            return back()->with('error', '❌ Terjadi kesalahan pada database. Silakan coba lagi.');
        }

        // ============= VALIDATION ERROR =============
        if ($exception instanceof ValidationException) {
            return parent::render($request, $exception);
        }

        // ============= 404 NOT FOUND =============
        if ($exception instanceof NotFoundHttpException) {
            return response()->view('errors.404', [], 404);
        }

        // ============= 405 METHOD NOT ALLOWED =============
        if ($exception instanceof MethodNotAllowedHttpException) {
            return response()->view('errors.405', [], 405);
        }

        // ============= 500 SERVER ERROR =============
        if ($this->isHttpException($exception)) {
            if ($exception->getStatusCode() == 500) {
                return response()->view('errors.500', [], 500);
            }
            if ($exception->getStatusCode() == 403) {
                return response()->view('errors.403', [], 403);
            }
            if ($exception->getStatusCode() == 419) {
                return redirect()->back()->with('error', '⚠️ Sesi Anda telah berakhir. Silakan refresh halaman dan coba lagi.');
            }
        }

        return parent::render($request, $exception);
    }
}