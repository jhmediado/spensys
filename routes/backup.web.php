<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AdminDashboarController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\CoreSubjectController;
use App\Http\Controllers\ElectiveController;
use App\Http\Controllers\GradeInputController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TeacherSubjectController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RequirementController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SectioningController;
use App\Http\Controllers\StudentAssignmentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentImportController;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherImportController;
use App\Http\Controllers\SectionSubjectScheduleController;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use App\Models\StudentRequirement;
use App\Models\StudentSubjectAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


use App\Http\Controllers\SubjectsController;
use App\Http\Controllers\TeacherScheduleController;
use App\Models\AcademicYear;

use App\Http\Controllers\AIAssistantController;

use App\Http\Controllers\TeacherDashboardController;



$enrollmentRoutes = function ($prefix, $name) {
    Route::model('requirement', StudentRequirement::class);

    Route::prefix("$prefix/students")->name("$name.students.")->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/create', [StudentController::class, 'create'])->name('create');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
        Route::post('/import', [StudentImportController::class, 'import'])->name('import.submit');
        Route::post('bulk-toggle-ispassed', [StudentController::class, 'bulkToggleIsPassed'])->name('bulk_toggle_ispassed');
        Route::get('/enrollment-requests', [\App\Http\Controllers\EnrollmentRequestController::class, 'index'])
            ->name('enrollment_requests.index');
        Route::post('/requirements/{requirement}/pass', [RequirementController::class, 'pass'])->name('requirements.pass');
        //     Route::post('/requirements/{requirement}/toggle-pass', [RequirementController::class, 'togglePass'])->name('requirements.togglePass');
    });

    Route::patch("$prefix/students/{student}/toggle-ispassed", [StudentController::class, 'toggleIsPassed'])
        ->name("$name.students.toggle_ispassed");
    Route::post("$prefix/students/requirements/{requirement}/toggle-pass", [RequirementController::class, 'togglePass'])
        ->name("$name.requirements.togglePass");
    Route::post("$prefix/students/bulk-pass-requirements", [StudentController::class, 'bulkPassRequirements'])
        ->name("$name.students.bulkPassRequirements");
};




//
// Authentication routes
//
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/admission-form', [AdmissionController::class, 'submit'])->name('admission.submit');

// Public admission form
Route::post('/admission/submit', [AdmissionController::class, 'submit'])->name('admission.submit');

//
// Admin routes
//
Route::middleware(['auth', 'no-cache', 'role:admin'])->group(function () use ($enrollmentRoutes) {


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
        Log::error("❌ Academic Year initialization or promotion failed: " . $e->getMessage());
        return redirect()->back()->with('error', '⚠️ The process failed. Check logs for detailed error.');
    }
})->name('academic.resetSamplee');
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');

    Route::get('/admin/schedule-builder/export-pdf', [SectionSubjectScheduleController::class, 'exportPdf'])
        ->name('schedule.builder.exportPdf');

    $enrollmentRoutes('admin', 'admin');
    // Dashboard
    Route::get('/admin-dashboard', [AdminDashboarController::class, 'index'])
        ->name('admin.dashboard');

    // Route::post('/admin/dashboard/update-room-count', [AdminDashboarController::class, 'updateRoomCount'])
    //     ->name('admin.dashboard.updateRoomCount');

    //SETTINGS


    // Settings index
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');

    // Unified update (room_count + section template)
    Route::post('/settings/update', [SettingsController::class, 'update'])->name('settings.update');

    Route::model('requirement', StudentRequirement::class);
    // Teachers CRUD
    Route::prefix('admin/teachers')->name('admin.teachers.')->group(function () {
        Route::get('/', [TeacherController::class, 'index'])->name('index');
        Route::get('/create', [TeacherController::class, 'create'])->name('create');
        Route::post('/', [TeacherController::class, 'store'])->name('store');
        Route::get('/{teacher}/edit', [TeacherController::class, 'edit'])->name('edit');
        Route::put('/{teacher}', [TeacherController::class, 'update'])->name('update');
        Route::delete('/{teacher}', [TeacherController::class, 'destroy'])->name('destroy');

        // Import
        // Route::get('/import', [TeacherImportController::class, 'showImportForm'])->name('import');
        Route::post('/import', [TeacherImportController::class, 'import'])->name('import.submit');
    });

    // Students CRUD
    Route::prefix('admin/students')->name('admin.students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/create', [StudentController::class, 'create'])->name('create');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');
        Route::post('bulk-toggle-ispassed', [StudentController::class, 'bulkToggleIsPassed'])
            ->name('bulk_toggle_ispassed');

        // ✅ PDF export for student details
        Route::get('/{student}/pdf', [StudentController::class, 'exportPdf'])->name('pdf');

        // Import
        // Route::get('/import', [StudentImportController::class, 'showImportForm'])->name('import');
        Route::post('/import', [StudentImportController::class, 'import'])->name('import.submit');
        Route::post('12/import', [StudentImportController::class, 'import12'])->name('import12.submit');
    });

    Route::get('/clusters/{cluster}/sections', [\App\Http\Controllers\StudentController::class, 'getSectionsByCluster'])
        ->name('clusters.sections');

    // Subjects CRUD
    Route::prefix('admin/subjects')->name('admin.subjects.')->group(function () {
        Route::get('/', [\App\Http\Controllers\SubjectController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\SubjectController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\SubjectController::class, 'store'])->name('store');
        Route::get('/{subject}/edit', [\App\Http\Controllers\SubjectController::class, 'edit'])->name('edit');
        Route::put('/{subject}', [\App\Http\Controllers\SubjectController::class, 'update'])->name('update');
        Route::delete('/{subject}', [\App\Http\Controllers\SubjectController::class, 'destroy'])->name('destroy');
    });

    // Academic Track
    Route::prefix('admin/track')->name('admin.track.')->group(function () {
        Route::get('/', [\App\Http\Controllers\TrackController::class, 'index'])->name('index');
    });
    // Teacher Subjects
    Route::prefix('admin')->name('admin.')->group(function () {
        // Route::get('/teacher-subjects', [TeacherSubjectController::class, 'index'])
        //     ->name('teacher_subjects.index');
        // Route::get('/teacher-subjects/create', [TeacherSubjectController::class, 'create'])
        //     ->name('teacher_subjects.create');
        // Route::post('/teacher-subjects', [TeacherSubjectController::class, 'store'])
        //     ->name('teacher_subjects.store');
        // Route::get('/teacher-subjects/{id}/edit', [TeacherSubjectController::class, 'edit'])
        //     ->name('teacher_subjects.edit');
        // Route::put('/teacher-subjects/{id}', [TeacherSubjectController::class, 'update'])
        //     ->name('teacher_subjects.update');
        // Route::delete('/teacher-subjects/{id}', [TeacherSubjectController::class, 'destroy'])
        //     ->name('teacher_subjects.destroy');


        // Subject-centric assignment
        Route::get('/teacher-subjects', [TeacherSubjectController::class, 'index'])
            ->name('teacher_subjects.index');
        // For AJAX/modal form content
        Route::get('/teacher-subjects/{id}/assign', [TeacherSubjectController::class, 'edit'])
            ->name('teacher_subjects.edit');
        // For form submission
        Route::put('/teacher-subjects/{id}/assign', [TeacherSubjectController::class, 'assignTeachers'])
            ->name('teacher_subjects.assignTeachers');
    });

    // Calendar
    Route::get('/teaching-schedule', function () {
        return view('admin.schedule.teachingschedule');
    })->name('admin.schedule.teachingschedule');

    // Route::prefix('admin/sections')->name('admin.sections.')->group(function () {
    //     Route::get('/', [\App\Http\Controllers\SectionController::class, 'index'])->name('index');
    //     Route::get('/create', [\App\Http\Controllers\SectionController::class, 'create'])->name('create');
    //     Route::post('/', [\App\Http\Controllers\SectionController::class, 'store'])->name('store');
    //     Route::get('/{section}/edit', [\App\Http\Controllers\SectionController::class, 'edit'])->name('edit');
    //     Route::put('/{section}', [\App\Http\Controllers\SectionController::class, 'update'])->name('update');
    //     Route::delete('/{section}', [\App\Http\Controllers\SectionController::class, 'destroy'])->name('destroy');
    // });

    // Academic Years
    Route::prefix('admin/academic-years')->name('admin.academicyear.')->group(function () {
        Route::get('/', [AcademicYearController::class, 'index'])->name('index');
        Route::post('/', [AcademicYearController::class, 'store'])->name('store');
        Route::put('/{academic_year}', [AcademicYearController::class, 'update'])->name('update');
        Route::delete('/{academic_year}', [AcademicYearController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('admin/clusters')->name('admin.clusters.')->group(function () {
        Route::get('/', [\App\Http\Controllers\ClusterController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\ClusterController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\ClusterController::class, 'store'])->name('store');
        Route::get('/{cluster}/edit', [\App\Http\Controllers\ClusterController::class, 'edit'])->name('edit');
        Route::put('/{cluster}', [\App\Http\Controllers\ClusterController::class, 'update'])->name('update');
        Route::delete('/{cluster}', [\App\Http\Controllers\ClusterController::class, 'destroy'])->name('destroy');

        // Toggle route
        Route::patch('/{cluster}/toggle', [\App\Http\Controllers\ClusterController::class, 'toggle'])->name('toggle');
    });



    // Student Settings
    Route::get('/admin/students/settings', [StudentController::class, 'settings'])->name('admin.students.settings');
    Route::post('/admin/students/settings/reset-passwords', [StudentController::class, 'resetPasswords'])->name('admin.students.settings.reset-passwords');
    // Teacher Settings

    Route::get('/admin/employees/settings', [TeacherController::class, 'employeeSettings'])->name('admin.employees.settings');
    Route::post('admin/employees/settings/reset-password', [TeacherController::class, 'resetEmployeePasswords'])->name('admin.employees.settings.reset-password');
    Route::put('admin/employees/settings/update-role/{employee}', [TeacherController::class, 'updateRole'])->name('admin.employees.settings.update-role');


    // Student Ranking
    Route::prefix('admin/ranks')->name('admin.ranks.')->group(function () {
        Route::get('/', [\App\Http\Controllers\StudentRankController::class, 'viewRanks'])->name('view');
        Route::post('/rank', [\App\Http\Controllers\StudentRankController::class, 'rankAndSave'])->name('rank');
    });



    // Sectioning


    // Route::prefix('admin/sectioning')->name('admin.sectioning.')->group(function () {
    //     // Route::get('/grade-11', [SectioningController::class, 'autoSectionGrade11'])
    //     //     ->name('grade11.auto_section');

    //     // Route::get('/grade-11/view', [SectioningController::class, 'showGrade11Sectioning'])
    //     //     ->name('grade11.view');

    //     Route::get('grade-11/{gradeLevel}', [SectioningController::class, 'showGradeSectioning'])
    //         ->name('grade.view');

    //     Route::get('{gradeLevel}', [SectioningController::class, 'autoSection'])
    //         ->name('auto_section');

    //     Route::post('/assign-adviser', [SectioningController::class, 'assignAdviser'])
    //         ->name('assign_adviser');  // ✅ fixed

    //     Route::put('{section}/update-name', [SectioningController::class, 'updateName'])
    //         ->name('update_section_name'); // ✅ fixed
    // });


    Route::prefix('admin/sectioning')->name('admin.sectioning.')->group(function () {
        // 👉 Show sectioning (Grade passed as param, either 11 or 12)
        Route::get('/grade/{gradeLevel}', [SectioningController::class, 'showGradeSectioning'])
            ->name('grade.view');

        // 👉 Auto-section a given grade
        Route::get('/auto/{gradeLevel}', [SectioningController::class, 'autoSection'])
            ->name('auto_section');

        // 👉 Auto-section both 11 and 12
        Route::get('/auto-all', [SectioningController::class, 'autoSectionAll'])
            ->name('auto_section_all');

        // 👉 Assign adviser
        Route::post('/assign-adviser', [SectioningController::class, 'assignAdviser'])
            ->name('assign_adviser');

        // 👉 Update section name
        Route::put('/{section}/update-name', [SectioningController::class, 'updateName'])
            ->name('update_section_name');
    });

    // Route::post('/students/{student}/auto-assign', [StudentAssignmentController::class, 'assign']);
    // Route::post('/students/{student}/auto-assign', [StudentAssignmentController::class, 'assign'])
    //     ->name('students.auto-assign');

    Route::prefix('admin/sectionsubjectassign')->name('sectionsubjectassign.')->group(function () {
        Route::get('/sections', [SectionController::class, 'index'])->name('sectionsubjectassign.sections.index');
        Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sectionsubjectassign.sections.show');
        Route::patch('/sections/{section}/subjects/{sectionSubject}/reassign', [SectionController::class, 'reassignTeacher'])->name('sectionsubject.reassign');
        Route::delete('/sections/{section}/subjects/{sectionSubject}', [SectionController::class, 'deleteSubject'])->name('sectionsubject.delete');
        Route::post('/sections/{section}/subjects/add', [SectionController::class, 'addElective'])->name('sectionsubject.add');

        // Teacher actions
        Route::delete('/sections/{section}/subjects/{sectionSubject}/teacher', [SectionController::class, 'unassignTeacher'])->name('sectionsubject.unassignTeacher');

        // Elective subject itself
        Route::delete('/sections/{section}/subjects/{sectionSubject}/elective', [SectionController::class, 'removeElective'])->name('sectionsubject.removeElective');
        Route::patch('/sections/{section}/subjects/{sectionSubject}/assign', [SectionController::class, 'assignElective'])->name('sectionsubject.assign');
    });


    Route::prefix('admin/assigned-subjects')->name('assigned-subjects.')->group(function () {
        Route::get('/', [\App\Http\Controllers\AssignedSubjectController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\AssignedSubjectController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\AssignedSubjectController::class, 'store'])->name('store');
        Route::get('/bulk-assign', [\App\Http\Controllers\AssignedSubjectController::class, 'bulkCreate'])->name('bulkCreate');      // <- GET for form
        Route::post('/bulk-assign', [\App\Http\Controllers\AssignedSubjectController::class, 'bulkStore'])->name('bulkStore');       // <- POST for storing
        Route::post('/bulk-delete', [\App\Http\Controllers\AssignedSubjectController::class, 'bulkDelete'])->name('bulkDelete');     // <- POST for deleting
        Route::get('/{assignedSubject}/edit', [\App\Http\Controllers\AssignedSubjectController::class, 'edit'])->name('edit');
        Route::put('/{assignedSubject}', [\App\Http\Controllers\AssignedSubjectController::class, 'update'])->name('update');
        Route::delete('/{assignedSubject}', [\App\Http\Controllers\AssignedSubjectController::class, 'destroy'])->name('destroy');
        Route::get('/{assignedSubject}', [\App\Http\Controllers\AssignedSubjectController::class, 'show'])->name('show');
        // Route::post('/assigned-subjects/bulk-delete', [\App\Http\Controllers\AssignedSubjectController::class, 'bulkDelete'])->name('bulkDelete');
    });
    // !! NOTE: Add additional load for advisory, for UI
    Route::prefix('/admin/teacher-subject-assignments')->name('teacher-subject-assignments.')->group(function () {
        Route::get('/', [\App\Http\Controllers\TeacherSubjectController::class, 'index'])->name('index');
        Route::post('/assign', [\App\Http\Controllers\TeacherSubjectController::class, 'store'])->name('store');
    });

    // Route::get('/admin/teachersubject', [TeacherSubjectController::class, 'index'])
    //     ->name('teacher-subject-assignments.index');
    Route::get('/admin/teacher-subject-matrix', [TeacherSubjectController::class, 'matrix'])
        ->name('teacher-subject-assignments.matrix');
    Route::post('/admin/teacher-subject-matrix', [TeacherSubjectController::class, 'matrixStore'])
        ->name('teacher-subject-assignments.matrix.store');
    // Route::get('/api/teacher-subject-dashboard', function () {
    //     $teachers = \App\Models\Employee::withCount('assignedSubjects as teaching_load')
    //         ->with(['advisedSections' => function ($q) {
    //             $q->select('id', 'name', 'adviser_id');
    //         }])
    //         ->orderBy('last_name')
    //         ->get();

    //     $assignments = DB::table('teacher_subject')
    //         ->select('employee_id', 'assigned_subject_id')
    //         ->get();

    //     // Debug log the first few teachers and assignments
    //     Log::info('Sample teachers', $teachers->take(3)->toArray());
    //     Log::info('Assignments sample', $assignments->take(5)->toArray());

    //     // Specifically, log if any teacher is an adviser for current academic year
    //     $currentAcademicYear = \App\Models\AcademicYear::getCurrentAcademicYear();
    //     $currentAcademicYearId = $currentAcademicYear ? $currentAcademicYear->id : null;
    //     Log::info('Current academic year', [
    //         'id' => $currentAcademicYearId,
    //         'object' => $currentAcademicYear,
    //     ]);

    //     foreach ($teachers as $teacher) {
    //         $adviserSections = \App\Models\Section::where('adviser_id', $teacher->id)
    //             ->whereHas('cluster', function ($q) use ($currentAcademicYearId) {
    //                 $q->where('academic_year_id', $currentAcademicYearId);
    //             })
    //             ->get();
    //         Log::info('Teacher adviser check', [
    //             'teacher_id' => $teacher->id,
    //             'name' => $teacher->first_name . ' ' . $teacher->last_name,
    //             'adviser_sections_current_year' => $adviserSections->pluck('name')->toArray(),
    //         ]);
    //     }

    //     return [
    //         'teachers' => $teachers,
    //         'assignments' => $assignments,
    //     ];
    // })->name('teacher-subject-assignments.api.dashboard');

    Route::prefix('admin/schedule-builder')->name('schedule.builder.')->group(function () {
        Route::get('/', [SectionSubjectScheduleController::class, 'index'])->name('index');
        Route::post('/', [SectionSubjectScheduleController::class, 'store'])->name('store');
        Route::match(['POST', 'PATCH'], 'schedule-items/{id}', [SectionSubjectScheduleController::class, 'update'])
            ->name('schedule.builder.update');
        Route::delete('/{id}', [SectionSubjectScheduleController::class, 'destroy'])->name('destroy');
    });

    Route::resource('core-subjects', CoreSubjectController::class)->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy'
    ]);

    Route::resource('electives', ElectiveController::class)->only([
        'index',
        'create',
        'store',
        'edit',
        'update',
        'destroy'
    ]);
});


//
// Teacher routes
//
Route::middleware(['auth', 'no-cache', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        // 🧭 Teacher Dashboard
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

        // 🧮 Grade Input Routes
        Route::get('gradeinput', [GradeInputController::class, 'sections'])->name('gradeinput.sections');
        Route::get('gradeinput/section/{sectionSubject}', [GradeInputController::class, 'students'])->name('gradeinput.students');
        Route::get('gradeinput/students/{sectionSubject}', [GradeInputController::class, 'students'])->name('gradeinput.students2');
        Route::post('gradeinput/section/{sectionSubject}/grades', [GradeInputController::class, 'gradesUpdate'])->name('gradeinput.section.grades.update');
        Route::post('gradeinput/grades/{sectionSubject}', [GradeInputController::class, 'gradesUpdate'])->name('gradeinput.grades.update');

        // 🗓️ Schedule
        Route::get('schedule', [TeacherScheduleController::class, 'showSchedule'])->name('schedule');
        Route::get('schedule/export-pdf', [TeacherScheduleController::class, 'exportPdf'])->name('teacher.schedule.exportPdf');
        
        // 📄 Grade PDFs
        Route::get('gradeinput/{sectionSubject}/pdf', [GradeInputController::class, 'exportStudentPdf'])
            ->name('sectionSubject.exportPdf');

        // 📊 Consolidated Grades
        Route::get('consolidated-grades', [TeacherController::class, 'consolidatedGrades'])
            ->name('consolidated-grades');
        Route::get('/teacher/consolidated-grades/pdf', [TeacherController::class, 'exportGradesPDF'])
            ->name('consolidated-grades.pdf');
        Route::get(
            '/teacher/consolidated-grades/print',
            [TeacherController::class, 'printPreview']
        )->name('consolidated-grades.print');

        // 👩‍🏫 Advisory Students
        Route::get('advisory-list', [TeacherController::class, 'advisoryList'])
            ->name('advisory-list');
    });

//
// Student routes
//
Route::middleware(['auth', 'no-cache', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        // 🧭 Dashboard
        Route::get('/dashboard', [App\Http\Controllers\StudentDashboardController::class, 'index'])
            ->name('dashboard');

        // 👤 Profiling
        Route::get('/profiling', [App\Http\Controllers\StudentProfileController::class, 'edit'])
            ->name('profiling.edit');
        Route::post('/profiling', [App\Http\Controllers\StudentProfileController::class, 'update'])
            ->name('profiling.update');
        Route::get('/profiling/pdf', [App\Http\Controllers\StudentProfileController::class, 'pdf'])
            ->name('profiling.pdf');

        // 📚 My Subjects
        Route::get('/my-subjects', [App\Http\Controllers\StudentSubjectAssignmentController::class, 'mySubjectsWeb'])
            ->name('my-subjects');
    });


//
// Registrar routes
//
Route::middleware(['auth', 'no-cache', 'role:registrar'])->group(function () use ($enrollmentRoutes) {
    $enrollmentRoutes('registrar', 'registrar');
    Route::get('/registrar/dashboard', fn() => view('registrar.dashboard'))->name('registrar.dashboard');
    Route::model('requirement', StudentRequirement::class);



    Route::prefix('registrar/students')->name('registrar.students.')->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('index');
        Route::get('/create', [StudentController::class, 'create'])->name('create');
        Route::post('/', [StudentController::class, 'store'])->name('store');
        Route::get('/{student}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{student}', [StudentController::class, 'update'])->name('update');
        Route::delete('/{student}', [StudentController::class, 'destroy'])->name('destroy');

        // Import
        // Route::get('/import', [StudentImportController::class, 'showImportForm'])->name('import');
        Route::post('/import', [StudentImportController::class, 'import'])->name('import.submit');
        Route::post('bulk-toggle-ispassed', [StudentController::class, 'bulkToggleIsPassed'])
            ->name('bulk_toggle_ispassed');


        // //Enrollment Request
        // Route::get('/enrollment-requests', [\App\Http\Controllers\EnrollmentRequestController::class, 'index'])
        //     ->name('enrollment_requests.index');
        // Route::post('/requirements/{requirement}/pass', [RequirementController::class, 'pass'])->name('requirements.pass');
        // Route::post('/requirements/{requirement}/toggle-pass', [RequirementController::class, 'togglePass'])->name('requirements.togglePass');
    });
});

Route::post('/ai/ask', [AIAssistantController::class, 'ask']);

