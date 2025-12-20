<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__ . '/../routes/web.php',
            __DIR__ . '/../routes/admin.php',
            __DIR__ . '/../routes/teacher.php',
            __DIR__ . '/../routes/student.php',
            __DIR__ . '/../routes/auth.php', // ✅ Add this line
        ],
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        /**
         * --------------------------------------------------------------------------
         * Global middleware (runs on every request)
         * --------------------------------------------------------------------------
         */
        $middleware->append([
            // Example: uncomment only if you have something like this
            // \App\Http\Middleware\NoCacheHeaders::class,
        ]);

        /**
         * --------------------------------------------------------------------------
         * Middleware aliases (used in routes)
         * --------------------------------------------------------------------------
         * These are the only ones that can be used like ->middleware('auth')
         */
        $middleware->alias([
            // ✅ Default Laravel authentication middleware
            'auth' => \App\Http\Middleware\Authenticate::class,

            // ✅ Email verification
            'verified' => \App\Http\Middleware\EnsureEmailIsVerified::class,

            // ✅ Custom role-based middleware
            'is_admin' => \App\Http\Middleware\IsAdmin::class,
            'is_teacher' => \App\Http\Middleware\IsTeacher::class,
            'is_student' => \App\Http\Middleware\IsStudent::class,

            // ✅ Add this line
            'redirect.if.unauthorized' => \App\Http\Middleware\RedirectIfUnauthorized::class,

            'role.redirect' => \App\Http\Middleware\RoleRedirectMiddleware::class,


            // ✅ Optional: custom “no-cache” middleware alias
            'no-cache' => \App\Http\Middleware\NoCacheHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
