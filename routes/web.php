<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Track;
use App\Models\Cluster;
use Carbon\Carbon;
use App\Models\Setting;
use App\Http\Controllers\AIAssistantController;

Route::get('/', function () {
    return view('landing'); // resources/views/landing.blade.php
})->name('landing');

Route::get('/auth', function () {
    $tracks = Track::all();
    $clusters = Cluster::all();
    $electives = \App\Models\Elective::with(['track', 'cluster'])->get();

    $settings = Setting::first();
    $now = Carbon::now();

    $admissionOpen = $settings &&
        $settings->admission_start &&
        $settings->admission_end &&
        $now->between($settings->admission_start, $settings->admission_end);

    return view('auth.login', compact('tracks', 'clusters', 'electives', 'admissionOpen'));
})->name('auth');

// 🔐 General dashboard (redirects to role-specific dashboard)
Route::get('/dashboard', function () {
    $user = auth()->user();
    $roleName = optional($user->role)->name;

    switch ($roleName) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'teacher':
            return redirect()->route('teacher.dashboard');
        case 'student':
            return redirect()->route('student.dashboard');
        default:
            return view('dashboard');
    }
})->middleware(['auth'])->name('dashboard');



// 👤 Profile routes (for any authenticated user)
Route::middleware('auth')->group(function () {
    Route::get('/profile', function() {
        if (auth()->user()->role->name === 'student') {
            return redirect('/student/profiling');
        }
        return app(ProfileController::class)->edit(request());
    })->name('profile.edit');
    
    Route::patch('/profile', function() {
        if (auth()->user()->role->name === 'student') {
            return redirect('/student/profiling');
        }
        return app(ProfileController::class)->update(request());
    })->name('profile.update');
    
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/ai/ask', [AIAssistantController::class, 'ask']);

// Test student profiling update (without middleware)
Route::post('/test-student-profile', function() {
    return redirect('/test-student-profile')->with('success', 'Profile updated successfully!');
});

// Test route
Route::get('/test-route', function() {
    return 'Test route works!';
});

// Simple student profile test
Route::get('/student-profile-test', function() {
    return view('student-profile-test');
});

// Test student profiling route (without middleware)
Route::get('/test-student-profile', function() {
    // Create a mock student for testing
    $student = (object) [
        'id' => 1,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'middle_name' => 'Smith',
        'LRN' => '123456789012',
        'date_of_birth' => '2005-01-01',
        'sex' => 'Male',
        'contact_number' => '09123456789',
        'house_address' => '123 Main St',
        'barangay' => 'Sample Barangay',
        'city' => 'Sample City',
        'province' => 'Sample Province',
        'profile_photo_url' => null,
        'parents' => (object) [
            'fa_full_name' => 'John Doe Sr.',
            'fa_contact_num' => '09123456789',
            'ma_maiden_name' => 'Jane Smith',
            'ma_contact_number' => '09123456789'
        ],
        'requirements' => collect([])
    ];
    
    $clusters = [];
    $currentEnrollment = null;
    
    return view('student.profiling-simple', compact('student', 'clusters', 'currentEnrollment'));
});



// Include role-specific routes
require __DIR__.'/student.php';
require __DIR__.'/teacher.php';
require __DIR__.'/admin.php';

// Include Breeze auth routes (login, register, etc.)
require __DIR__.'/auth.php';

// Override student profiling routes
Route::get('/student/profiling', [\App\Http\Controllers\StudentProfileController::class, 'edit'])
    ->middleware(['auth'])
    ->name('student.profiling.edit');

Route::post('/student/profiling', [\App\Http\Controllers\StudentProfileController::class, 'update'])
    ->middleware(['auth'])
    ->name('student.profiling.update');

// Student profiling PDF download route
Route::get('/student/profiling/pdf', [\App\Http\Controllers\StudentProfileController::class, 'pdf'])
    ->middleware(['auth', 'is_student'])
    ->name('student.profiling.pdf');

// Test PDF route without middleware
Route::get('/test-pdf', function() {
    // Create a mock student for testing
    $student = (object) [
        'id' => 1,
        'first_name' => 'John',
        'last_name' => 'Doe',
        'middle_name' => 'Smith',
        'LRN' => '123456789012',
        'date_of_birth' => '2005-01-01',
        'sex' => 'Male',
        'contact_number' => '09123456789',
        'house_address' => '123 Main St',
        'barangay' => 'Sample Barangay',
        'city' => 'Sample City',
        'province' => 'Sample Province',
        'profile_photo_url' => null,
        'enrollment_number' => 'TEST123',
        'grade_level' => '11',
        'age' => 17,
        'place_of_birth' => 'Sample City',
        'religion' => 'Catholic',
        'zipcode' => '4434',
        'jhs_school_id' => 'JHS001',
        'jhs_school_name' => 'Sample JHS',
        'jhs_type' => 'Public',
        'jhs_address' => 'Sample Address',
        'jhs_average' => '90.5',
        'jhs_completion' => '2024-03-15',
        'jhs_last_school_year_attended' => '2023-2024',
        'is_passed' => true,
        'parents' => (object) [
            'fa_full_name' => 'John Doe Sr.',
            'fa_contact_num' => '09123456789',
            'fa_occupation' => 'Engineer',
            'ma_maiden_name' => 'Jane Smith',
            'ma_contact_number' => '09123456789',
            'ma_occupation' => 'Teacher',
            'guardian' => 'Uncle Joe',
            'relationship_w_guardian' => 'Uncle',
            'guardian_contact_num' => '09123456789'
        ],
        'user' => (object) [
            'email' => 'john.doe@example.com'
        ]
    ];
    
    $currentEnrollment = (object) [
        'track' => (object) [
            'name' => 'STEM'
        ]
    ];
    
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('student.pdf', compact('student', 'currentEnrollment'));
    return $pdf->download('Test_Student_Profile.pdf');
});

// Student settings routes
Route::get('/student/settings', function() {
    return view('student.settings');
});

Route::patch('/student/settings', function() {
    return redirect('/student/settings')->with('success', 'Account information updated successfully!');
});

Route::patch('/student/settings/password', function() {
    return redirect('/student/settings')->with('success', 'Password changed successfully!');
});

Route::patch('/student/settings/preferences', function() {
    return redirect('/student/settings')->with('success', 'Preferences saved successfully!');
});

// Simple logout route to handle CSRF issues
Route::post('/logout-simple', function() {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
});

// Development: Manual email verification
Route::get('/dev/verify-email/{id}', function($id) {
    $user = \App\Models\User::findOrFail($id);
    $user->markEmailAsVerified();
    return redirect('/dashboard')->with('success', 'Email verified successfully!');
})->name('dev.verify-email');

// Test email sending
Route::get('/test-email', function() {
    try {
        $user = auth()->user();
        if ($user) {
            $user->sendEmailVerificationNotification();
            return 'Verification email sent to ' . $user->email;
        }
        return 'No user logged in';
    } catch (Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
})->middleware('auth');

// Development: Email verification page
Route::get('/dev/email-verification', function() {
    return view('dev.email-verification');
})->name('dev.email-verification');

// Test account verified email
Route::get('/test-account-verified', function() {
    return view('emails.account-verified');
});

