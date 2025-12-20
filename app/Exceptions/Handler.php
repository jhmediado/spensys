<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontReport = [];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        // 
    }

    public function render($request, Throwable $exception)
    {
        $statusCode = 500;

        if (method_exists($exception, 'getStatusCode')) {
            $statusCode = $exception->getStatusCode();
        }
        $customMessage = $exception->getMessage() ?: null;

        // Custom handling for 403
        if ($statusCode == 403) {
            // Invalidate session and redirect to login
            auth()->logout(); // Just in case, log the user out
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Optionally: display a flash message
            return redirect()->route('login')->withErrors(['forbidden' => 'You do not have permission to access this page.']);
        }

        return response()->view('errors.custom', [
            'code' => $statusCode,
            'message' => $customMessage
        ], $statusCode);
    }
}
