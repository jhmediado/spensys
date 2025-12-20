<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AwardController,
    TeacherDashboardController,
    GradeInputController,
    TeacherScheduleController,
    TeacherController
};

// 🧑‍🏫 Teacher Dashboard & Related Routes
Route::middleware(['auth', 'verified', 'is_teacher', 'redirect.if.unauthorized', 'no-cache'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        // 🧭 Teacher Dashboard
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])
        ->name('dashboard');

        // 🧮 Grade Input Routes
        Route::get('/gradeinput', [GradeInputController::class, 'sections'])->name('gradeinput.sections');
        Route::get('/gradeinput/section/{sectionSubject}', [GradeInputController::class, 'students'])->name('gradeinput.students');
        Route::get('/gradeinput/students/{sectionSubject}', [GradeInputController::class, 'students'])->name('gradeinput.students2');
        Route::post('/gradeinput/section/{sectionSubject}/grades', [GradeInputController::class, 'gradesUpdate'])->name('gradeinput.section.grades.update');
        Route::post('/gradeinput/grades/{sectionSubject}', [GradeInputController::class, 'gradesUpdate'])->name('gradeinput.grades.update');

        // 📄 Grade PDFs
        Route::get('/gradeinput/{sectionSubject}/pdf', [GradeInputController::class, 'exportStudentPdf'])
            ->name('sectionSubject.exportPdf');

        // 🗓️ Teacher Schedule
          Route::get('/schedule', [TeacherScheduleController::class, 'showSchedule'])
        ->name('schedule');

        Route::get('/schedule/export-pdf', [TeacherScheduleController::class, 'exportPdf'])
            ->name('schedule.exportPdf');

        // 📊 Consolidated Grades
        Route::get('/consolidated-grades', [TeacherController::class, 'consolidatedGrades'])
            ->name('consolidated-grades');
        Route::get('/consolidated-grades/pdf', [TeacherController::class, 'exportGradesPDF'])
            ->name('consolidated-grades.pdf');
        Route::get('/consolidated-grades/print', [TeacherController::class, 'printPreview'])
            ->name('consolidated-grades.print');

        // 👩‍🏫 Advisory Students
        Route::get('/advisory-list', [TeacherController::class, 'advisoryList'])
            ->name('advisory-list');

        Route::post('/students/{student}/awards', [AwardController::class, 'store'])
        ->name('awards.store');
    });
