<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleRedirectMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role  Expected role name ('admin', 'teacher', 'student')
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = Auth::user();

        // 🚪 Not logged in → redirect to login
        if (! $user) {
            return redirect()->route('login');
        }

        // 🧠 Make sure we read from DB relationship, not session
        $userRole = $user->role ? $user->role->name : null;

        // ✅ If user has the correct role, continue
        if ($userRole === $role) {
            return $next($request);
        }

        // 🚫 Wrong role → redirect to correct dashboard
        if ($userRole === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Access denied.');
        }

        if ($userRole === 'teacher') {
            return redirect()->route('teacher.dashboard')
                ->with('error', 'Access denied.');
        }

        if ($userRole === 'student') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Access denied.');
        }

        // Fallback
        return redirect()->route('login');
    }
}
