<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        if ($request->user()->markEmailAsVerified()) {
            event(new Verified($request->user()));
        }

        $user = auth()->user();

        if ($user->role->name === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false).'?verified=1');
        } elseif ($user->role->name === 'teacher') {
            return redirect()->intended(route('teacher.dashboard', absolute: false).'?verified=1');
        } elseif ($user->role->name === 'student') {
            return redirect()->intended(route('student.dashboard', absolute: false).'?verified=1');
        }

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
