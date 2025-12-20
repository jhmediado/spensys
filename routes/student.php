<?php

use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentScheduleController;
use App\Http\Controllers\StudentSubjectAssignmentController;
use Illuminate\Support\Facades\Route;

// 🎓 Student Dashboard & Related Routes
Route::middleware([
    'auth',
    'verified',
    'is_student',
    'redirect.if.unauthorized',
    'no-cache',
])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/enrollment-requests', [\App\Http\Controllers\EnrollmentRequestController::class, 'index'])
            ->name('enrollment_requests.index');
        // 🧭 Dashboard
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])
            ->name('dashboard');
            
        // Test route
        Route::get('/test', function() {
            return 'Student routes are working!';
        })->name('test');

        // 👤 Profiling (commented out - using override in web.php)
        // Route::get('/profiling', [StudentProfileController::class, 'edit'])
        //     ->name('profiling.edit');
        // Route::post('/profiling', [StudentProfileController::class, 'update'])
        //     ->name('profiling.update');
        // Route::get('/profiling/pdf', [StudentProfileController::class, 'pdf'])
        //     ->name('profiling.pdf');

        // 📚 My Subjects
        Route::get('/my-subjects', [StudentSubjectAssignmentController::class, 'mySubjectsWeb'])
            ->name('my-subjects');
      

        // 🗓️ Schedule
        Route::get('/schedule', [StudentScheduleController::class, 'index'])
        ->name('schedule.show');

        Route::get('/schedule/json', [StudentScheduleController::class, 'json'])
            ->name('schedule.json');

        Route::get('/awards', [\App\Http\Controllers\StudentAwardController::class, 'index'])
            ->name('student_awards.index');
    });
