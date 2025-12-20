<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfUnauthorized
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // If not logged in, redirect to login page
        if (!$user) {
            return redirect()->route('login');
        }

        // Determine the required role from route middleware
        $requiredRoles = collect($request->route()->middleware())
            ->filter(fn($m) => in_array($m, ['is_admin', 'is_teacher', 'is_student']))
            ->values();

        // If route has no role restriction, proceed
        if ($requiredRoles->isEmpty()) {
            return $next($request);
        }

        // Map role middleware to role names
        $roleMap = [
            'is_admin' => 'admin',
            'is_teacher' => 'teacher',
            'is_student' => 'student',
        ];

        // Get the first required role for this route
        $requiredRole = $roleMap[$requiredRoles->first()] ?? null;

        // If user's role doesn't match, redirect to their dashboard
        if ($requiredRole && $user->role && $user->role->name !== $requiredRole) {
            return redirect()->route($user->role->name . '.dashboard')
                ->with('error', 'Access denied.');
        }

        return $next($request);
    }
}
