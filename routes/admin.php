<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AdminDashboarController;
use App\Http\Controllers\AssignedSubjectController;
use App\Http\Controllers\ClusterController;
use App\Http\Controllers\CoreSubjectController;
use App\Http\Controllers\ElectiveController;
use App\Http\Controllers\EnrollmentRequestController;
use App\Http\Controllers\LogViewerController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SectioningController;
use App\Http\Controllers\SectionSubjectScheduleController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\StudentRankController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherImportController;
use App\Http\Controllers\TeacherSubjectController;
use App\Http\Controllers\TrackController;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RejectedStudentController;


// ✅ Admin-only routes
Route::middleware([
    'auth',
    'is_admin',
    'redirect.if.unauthorized',
    'no-cache',

])->group(function () {

    // Route::get('/enrollment-requests', [\App\Http\Controllers\EnrollmentRequestController::class, 'index'])
    //     ->name('enrollment_requests.index');

    // 🔹 Admin Dashboard
    Route::get('/admin-dashboard', [AdminDashboarController::class, 'index'])
        ->name('admin.dashboard');


    // 🔹 Enrollment Routes
    Route::prefix('admin/enrollment')->name('admin.enrollment.')->group(function () {
        Route::get('/', [EnrollmentRequestController::class, 'index'])->name('index');
        Route::get('history', [EnrollmentRequestController::class, 'history'])->name('history');
        Route::get('{student}/profile', [EnrollmentRequestController::class, 'showProfile'])->name('profile');
        Route::post('{id}/approve', [EnrollmentRequestController::class, 'approve'])->name('approve');
        Route::post('{id}/reject', [EnrollmentRequestController::class, 'reject'])->name('reject');
        Route::post('{id}/eenroll', [EnrollmentRequestController::class, 'enroll'])->name('enroll');
        Route::delete('{id}', [EnrollmentRequestController::class, 'destroyEnrollment'])->name('destroy');
    });

    // 🔹 Rejected Enrollment Requests
    Route::prefix('admin/rejected')->name('admin.rejected.')->group(function () {

        Route::get('/', [RejectedStudentController::class, 'index'])
            ->name('index');

        Route::patch('{student}/restore', [RejectedStudentController::class, 'restore'])
            ->name('restore');
    });

    // 🔹 Reset Academic Year
    Route::post('/academic/reset-sample', function () {
        try {
            // 1️⃣ Initialize current academic year (copy tracks, clusters, electives, etc.)
            AcademicYear::initializeCurrentYear();
            Log::info('✅ Academic year initialization complete.');

            // 2️⃣ Promote eligible students (move Grade 11 → 12 if qualified)
            AcademicYear::promoteEligibleStudentsToNextGrade();
            Log::info('🎓 Student promotion process completed.');

            // 3️⃣ Return success message
            return redirect()->back()->with('success', '✅ Academic Year initialized and student promotions processed successfully.');
        } catch (\Exception $e) {
            Log::error('❌ Academic Year initialization or promotion failed: '.$e->getMessage());

            return redirect()->back()->with('error', '⚠️ The process failed. Check logs for detailed error.');
        }
    })->name('academic.resetSample');

    // 🔹 Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/update', [SettingsController::class, 'update'])->name('settings.update');

    // 🔹 Schedule Builder PDF Export
    Route::get('/admin/schedule-builder/export-pdf', [SectionSubjectScheduleController::class, 'exportPdf'])
        ->name('schedule.builder.exportPdf');

    // 🔹 Teachers CRUD
    Route::prefix('admin/teachers')->name('admin.teachers.')->group(function () {
        Route::get('/', [TeacherController::class, 'index'])->name('index');
        Route::get('/create', [TeacherController::class, 'create'])->name('create');
        Route::post('/', [TeacherController::class, 'store'])->name('store');
        Route::get('/{teacher}/edit', [TeacherController::class, 'edit'])->name('edit');
        Route::put('/{teacher}', [TeacherController::class, 'update'])->name('update');
        Route::delete('/{teacher}', [TeacherController::class, 'destroy'])->name('destroy');
        Route::post('/import', [TeacherImportController::class, 'import'])->name('import.submit');

        // ✅ Add this line for password reset
        Route::post('/reset-password', [TeacherController::class, 'resetEmployeePasswords'])
            ->name('reset-password');
    });

    Route::get('/admin/students/export-pdf', [StudentController::class, 'exportPdff'])
        ->name('admin.students.exportPdff');
    // 🔹 Students CRUD
    Route::prefix('admin/students')->name('admin.students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/create', [StudentController::class, 'create'])->name('create');
        Route::get('archived', [StudentController::class, 'archived'])->name('archived');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::get('/{student}', [StudentController::class, 'show'])->name('show');
        Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
        

        Route::post('bulk-toggle-ispassed', [StudentController::class, 'bulkToggleIsPassed'])
            ->name('bulk_toggle_ispassed');
        Route::get('/{student}/pdf', [StudentController::class, 'exportPdf'])->name('pdf');
        Route::post('/import', [StudentImportController::class, 'import'])->name('import.submit');
        Route::post('12/import', [StudentImportController::class, 'import12'])->name('import12.submit');




        Route::post('bulk-pass-requirements', [EnrollmentRequestController::class, 'bulkPassRequirements'])
            ->name('bulkPassRequirements');
        


        Route::post('toggle-ispassed/{student}', [StudentController::class, 'toggleIsPasseds'])->name('toggleIsPassed');
        Route::patch('{student}/archive', [StudentController::class, 'archive'])->name('archive');
        Route::patch('{student}/restore', [StudentController::class, 'restore'])->name('restore');
        Route::delete('{student}/permanent-delete', [StudentController::class, 'permanentDelete'])->name('permanent-delete');
        Route::get('graduated/{student}/profile', [StudentController::class, 'graduatedProfile'])->name('graduated.profile');
        Route::post('{student}/fix-enrollment', [StudentController::class, 'fixEnrollment'])->name('fix-enrollment');
    });

    // 🔹 Clusters → Sections AJAX
    Route::get('/clusters/{cluster}/sections', [StudentController::class, 'getSectionsByCluster'])
        ->name('clusters.sections');

    // 🔹 Subjects CRUD
    Route::prefix('admin/subjects')->name('admin.subjects.')->group(function () {
        Route::get('/', [SubjectController::class, 'index'])->name('index');
        Route::get('/download', [SubjectController::class, 'downloadPdf'])->name('download');
        Route::get('/create', [SubjectController::class, 'create'])->name('create');
        Route::post('/', [SubjectController::class, 'store'])->name('store');
        Route::get('/{subject}/edit', [SubjectController::class, 'edit'])->name('edit');
        Route::put('/{subject}', [SubjectController::class, 'update'])->name('update');
        Route::delete('/{subject}', [SubjectController::class, 'destroy'])->name('destroy');
    });

    // 🔹 Academic Track
    Route::prefix('admin/tracks')->name('admin.tracks.')->group(function () {
        Route::get('/', [TrackController::class, 'index'])->name('index');
        Route::post('/', [TrackController::class, 'store'])->name('store');
        Route::put('/{track}', [TrackController::class, 'update'])->name('update');
        Route::delete('/{track}', [TrackController::class, 'destroy'])->name('destroy');
    });

    // 🔹 Teacher Subjects
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/teacher-subjects', [TeacherSubjectController::class, 'index'])->name('teacher_subjects.index');
        Route::get('/teacher-subjects/{id}/assign', [TeacherSubjectController::class, 'edit'])->name('teacher_subjects.edit');
        Route::put('/teacher-subjects/{id}/assign', [TeacherSubjectController::class, 'assignTeachers'])->name('teacher_subjects.assignTeachers');
    });

    // 🔹 Teaching Schedule (calendar)
    Route::get('/teaching-schedule', fn () => view('admin.schedule.teachingschedule'))
        ->name('admin.schedule.teachingschedule');

    // 🔹 Academic Years CRUD
    Route::prefix('admin/academic-years')->name('admin.academicyear.')->group(function () {
        Route::get('/', [AcademicYearController::class, 'index'])->name('index');
        Route::post('/', [AcademicYearController::class, 'store'])->name('store');
        Route::put('/{academic_year}', [AcademicYearController::class, 'update'])->name('update');
        Route::delete('/{academic_year}', [AcademicYearController::class, 'destroy'])->name('destroy');
    });

    // 🔹 Clusters CRUD
    Route::prefix('admin/clusters')->name('admin.clusters.')->group(function () {
        Route::get('/', [ClusterController::class, 'index'])->name('index');
        Route::get('/create', [ClusterController::class, 'create'])->name('create');
        Route::post('/', [ClusterController::class, 'store'])->name('store');
        Route::get('/{cluster}/edit', [ClusterController::class, 'edit'])->name('edit');
        Route::put('/{cluster}', [ClusterController::class, 'update'])->name('update');
        Route::delete('/{cluster}', [ClusterController::class, 'destroy'])->name('destroy');
        Route::patch('/{cluster}/toggle', [ClusterController::class, 'toggle'])->name('toggle');
    });

    // 🔹 Student & Employee Settings
    Route::get('/admin/students/settings', [StudentController::class, 'settings'])->name('admin.students.settings');
    Route::post('/admin/students/settings/reset-passwords', [StudentController::class, 'resetPasswords'])->name('admin.students.settings.reset-passwords');

    Route::get('/admin/employees/settings', [TeacherController::class, 'employeeSettings'])->name('admin.employees.settings');
    Route::post('/admin/employees/settings/reset-password', [TeacherController::class, 'resetEmployeePasswords'])->name('admin.employees.settings.reset-password');
    Route::put('/admin/employees/settings/update-role/{employee}', [TeacherController::class, 'updateRole'])->name('admin.employees.settings.update-role');

    // 🔹 Student Ranking
    Route::prefix('admin/ranks')->name('admin.ranks.')->group(function () {
        Route::get('/', [StudentRankController::class, 'viewRanks'])->name('view');
        Route::post('/rank', [StudentRankController::class, 'rankAndSave'])->name('rank');
    });

    // 🔹 Sectioning System
    Route::prefix('admin/sectioning')->name('admin.sectioning.')->group(function () {
        Route::get('/grade/{gradeLevel}', [SectioningController::class, 'showGradeSectioning'])->name('grade.view');
        Route::post('/auto/{gradeLevel}', [SectioningController::class, 'autoSection'])->name('auto_section');
        Route::get('/auto-all', [SectioningController::class, 'autoSectionAll'])->name('auto_section_all');
        Route::post('/assign-adviser', [SectioningController::class, 'assignAdviser'])->name('assign_adviser');
        Route::put('/{section}/update-name', [SectioningController::class, 'updateName'])->name('update_section_name');
        Route::post('/unassign-student', [SectioningController::class, 'unassignStudent'])->name('unassign_student');
        Route::post('/manual-assign', [SectioningController::class, 'manualAssign'])->name('manual_assign');
        Route::post('/unassign-student', [SectioningController::class, 'unassignStudent'])->name('unassign_student');
    });

    // 🔹 Section Subject Assignments
    Route::prefix('admin/sectionsubjectassign')->name('sectionsubjectassign.')->group(function () {
        Route::get('/sections', [SectionController::class, 'index'])->name('sectionsubjectassign.sections.index');
        Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sectionsubjectassign.sections.show');
        Route::patch('/sections/{section}/subjects/{sectionSubject}/reassign', [SectionController::class, 'reassignTeacher'])->name('sectionsubject.reassign');
        Route::delete('/sections/{section}/subjects/{sectionSubject}', [SectionController::class, 'deleteSubject'])->name('sectionsubject.delete');
        Route::post('/sections/{section}/subjects/add', [SectionController::class, 'addElective'])->name('sectionsubject.add');
        Route::delete('/sections/{section}/subjects/{sectionSubject}/teacher', [SectionController::class, 'unassignTeacher'])->name('sectionsubject.unassignTeacher');
        Route::delete('/sections/{section}/subjects/{sectionSubject}/elective', [SectionController::class, 'removeElective'])->name('sectionsubject.removeElective');
        Route::patch('/sections/{section}/subjects/{sectionSubject}/assign', [SectionController::class, 'assignElective'])->name('sectionsubject.assign');
    });

    // 🔹 Assigned Subjects CRUD
    Route::prefix('admin/assigned-subjects')->name('assigned-subjects.')->group(function () {
        Route::get('/', [AssignedSubjectController::class, 'index'])->name('index');
        Route::get('/create', [AssignedSubjectController::class, 'create'])->name('create');
        Route::post('/', [AssignedSubjectController::class, 'store'])->name('store');
        Route::get('/bulk-assign', [AssignedSubjectController::class, 'bulkCreate'])->name('bulkCreate');
        Route::post('/bulk-assign', [AssignedSubjectController::class, 'bulkStore'])->name('bulkStore');
        Route::post('/bulk-delete', [AssignedSubjectController::class, 'bulkDelete'])->name('bulkDelete');
        Route::get('/{assignedSubject}/edit', [AssignedSubjectController::class, 'edit'])->name('edit');
        Route::put('/{assignedSubject}', [AssignedSubjectController::class, 'update'])->name('update');
        Route::delete('/{assignedSubject}', [AssignedSubjectController::class, 'destroy'])->name('destroy');
        Route::get('/{assignedSubject}', [AssignedSubjectController::class, 'show'])->name('show');
    });

    // 🔹 Teacher Subject Assignments
    Route::prefix('/admin/teacher-subject-assignments')->name('teacher-subject-assignments.')->group(function () {
        Route::get('/', [TeacherSubjectController::class, 'index'])->name('index');
        Route::post('/assign', [TeacherSubjectController::class, 'store'])->name('store');
    });

    // 🔹 Teacher-Subject Matrix
    Route::get('/admin/teacher-subject-matrix', [TeacherSubjectController::class, 'matrix'])
        ->name('teacher-subject-assignments.matrix');
    Route::post('/admin/teacher-subject-matrix', [TeacherSubjectController::class, 'matrixStore'])
        ->name('teacher-subject-assignments.matrix.store');

    // 🔹 Schedule Builder CRUD
    Route::prefix('admin/schedule-builder')->name('schedule.builder.')->group(function () {
        Route::get('/', [SectionSubjectScheduleController::class, 'index'])->name('index');
        Route::post('/', [SectionSubjectScheduleController::class, 'store'])->name('store');
        Route::match(['POST', 'PATCH'], 'schedule-items/{id}', [SectionSubjectScheduleController::class, 'update'])->name('update');
        Route::delete('/{id}', [SectionSubjectScheduleController::class, 'destroy'])->name('destroy');
    });

    // 🔹 Core Subjects CRUD
    Route::resource('core-subjects', CoreSubjectController::class)->only([
        'index', 'create', 'store', 'edit', 'update', 'destroy',
    ]);

    Route::patch('core-subjects/{subject}/toggle', [CoreSubjectController::class, 'toggle'])
        ->name('core-subjects.toggle');

    // 🔹 Electives CRUD
    Route::resource('electives', ElectiveController::class)->only([
        'index', 'create', 'store', 'edit', 'update', 'destroy',
    ]);

    Route::patch('electives/{elective}/toggle', [ElectiveController::class, 'toggle'])
        ->name('admin.electives.toggle');

    // !FOR DEVELOPMENT PURPOSES ONLY
    // Show password form
    Route::get('/logs', [LogViewerController::class, 'index'])->name('logs.index');

    // Handle password submission
    Route::post('/logs', [LogViewerController::class, 'verifyPassword'])->name('logs.verify');
    
    // User Verification
    Route::get('/users/verification', [\App\Http\Controllers\Admin\UserVerificationController::class, 'index'])->name('admin.users.verification');
    Route::patch('/users/{user}/verify', [\App\Http\Controllers\Admin\UserVerificationController::class, 'verify'])->name('admin.users.verify');
    Route::post('/users/test-email', [\App\Http\Controllers\Admin\UserVerificationController::class, 'testEmail'])->name('admin.users.test-email');
});
