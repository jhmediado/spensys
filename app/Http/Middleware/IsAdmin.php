<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->role && $user->role->name === 'admin') {
            return $next($request);
        }

        // 🚀 Redirect unauthorized users back to their own dashboard
        if ($user && $user->role && in_array($user->role->name, ['teacher', 'student'])) {
            return redirect()->route($user->role->name . '.dashboard')
                ->with('error', 'Access denied.');
        }

        // If not logged in, go to login
        return redirect()->route('login');
    }
}
