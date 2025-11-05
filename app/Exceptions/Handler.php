<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Throwable;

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

        $this->renderable(function (ThrottleRequestsException $e, $request) {
            // Hanya berlaku jika request bukan dari API (yaitu dari form web)
            if (! $request->wantsJson()) {
                // Atur waktu tunggu (lockout) selama 2 menit (120 detik)
                // Ini akan mengesampingkan waktu default (1 menit)
                $retryAfter = 120; // 2 menit

                return back()
                    ->with('error', 'Anda telah melampaui batas permintaan, coba lagi dalam 2 menit.')
                    ->withHeaders([
                        'Retry-After' => $retryAfter,
                    ]);
            }
        });
    }

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof PostTooLargeException) {
            return back()->withErrors(['file' => 'Ukuran file terlalu besar, maksimal 5MB'])->withInput();
        }

        return parent::render($request, $exception);
    }
}
