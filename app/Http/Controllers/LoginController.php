<?php

namespace App\Http\Controllers;

use App\Models\Track;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        $currentAcademicYear = \App\Models\AcademicYear::getCurrentAcademicYear();

        // Only clusters that are active and for the current academic year
        $clusters = \App\Models\Cluster::activeForAcademicYear($currentAcademicYear->id)->get();

        // All tracks, but normally you might also want to eager load only the correct clusters
        $tracks = \App\Models\Track::with(['clusters' => function ($q) use ($currentAcademicYear) {
            $q->activeForAcademicYear($currentAcademicYear->id);
        }])->get();

        // Check if admission is open
        $settings = \App\Models\Setting::first();
        $now = now();
        $admissionOpen = $settings &&
            $settings->admission_start &&
            $settings->admission_end &&
            $now->between($settings->admission_start, $settings->admission_end);

        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        // Get electives for the current academic year
        $electives = \App\Models\Elective::where('academic_year_id', $currentAcademicYear->id)->get();

        return response()
            ->view('auth.login', compact('tracks', 'clusters', 'admissionOpen', 'electives'))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'user_code' => 'required',
            'password' => 'required',
        ]);

        $user = null;

        // Try Admin by email
        $userByEmail = \App\Models\User::where('email', $credentials['user_code'])->first();
        if ($userByEmail && $userByEmail->hasRole('admin')) {
            $user = $userByEmail;
        }

        // Try by employee_code for admin or teacher
        if (!$user) {
            $employee = \App\Models\Employee::where('employee_code', $credentials['user_code'])->first();
            if ($employee && $employee->user) {
                $user = $employee->user;
            }
        }

        // Try student by LRN
        if (!$user) {
            $student = \App\Models\Student::where('lrn', $credentials['user_code'])->first();
            if ($student && $student->user) {
                $user = $student->user;
            }
        }

        if (!$user) {
            return back()->withErrors([
                'user_code' => 'Invalid credentials',
            ])->onlyInput('user_code');
        }

        if (\Illuminate\Support\Facades\Hash::check($credentials['password'], $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            // Redirect by role
            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->hasRole('teacher')) {
                return redirect()->route('teacher.dashboard');
            } elseif ($user->hasRole('student')) {
                return redirect()->route('student.dashboard');
            } elseif ($user->hasRole('registrar')) {
                return redirect()->route('registrar.dashboard');
            } else {
                // fallback, for any other role
                dd("Other role");
            }
        }

        return back()->withErrors([
            'user_code' => 'Invalid credentials',
        ])->onlyInput('user_code');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return redirect('/login');
        //  dd(session()->all());
    }
}
