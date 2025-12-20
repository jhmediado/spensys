<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Section;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Cluster;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::whereHas('user', function ($q) {
            $q->where('role_id', 2);
        })->with(['user', 'cluster']);

        // SEARCH BAR
        $search = $request->input('search'); // keep this variable
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%$search%")
                    ->orWhere('first_name', 'like', "%$search%")
                    ->orWhere('last_name', 'like', "%$search%")
                    ->orWhereHas('user', function ($q2) use ($search) {
                        $q2->where('email', 'like', "%$search%");
                    });
            });
        }

        // INDIVIDUAL FILTERS
        if ($employee_code = $request->input('employee_code')) {
            $query->where('employee_code', 'like', "%$employee_code%");
        }
        if ($first_name = $request->input('first_name')) {
            $query->where('first_name', 'like', "%$first_name%");
        }
        if ($email = $request->input('email')) {
            $query->whereHas('user', function ($q2) use ($email) {
                $q2->where('email', 'like', "%$email%");
            });
        }
       
        if ($cluster_id = $request->input('cluster_id')) {
            $query->whereHas('cluster', function ($q) use ($cluster_id) {
                $q->where('id', $cluster_id)
                ->where('is_active', true);
            });
        }

        // SORTING
        $sort = $request->input('sort', 'id');
        $direction = $request->input('direction', 'asc');

        if (in_array($sort, ['employee_code', 'first_name', 'last_name', 'middle_name', 'suffix'])) {
            $query->orderBy($sort, $direction);
        } elseif ($sort === 'email') {
            $query->orderBy(
                User::select('email')
                    ->whereColumn('users.id', 'employees.user_id'),
                $direction
            );
        } else {
            $query->orderBy('id', 'asc');
        }

        // PAGINATION
        $teachers = $query->paginate(5)->withQueryString();
        
        $tracks = \App\Models\Track::all();
        $clusters = Cluster::active()
        ->with('track')
        ->orderBy('name')
        ->get();

        return view('admin.teacher', compact('teachers', 'search', 'tracks', 'clusters'));
    }

    public function create()
    {
        try {
            $tracks = \App\Models\Track::all();
            $clusters = \App\Models\Cluster::active()
                ->with('track')
                ->get();

            return view('admin.teachercrud.create', compact('tracks', 'clusters'));
        } catch (\Exception $e) {
            \Log::error('Error in TeacherController@create: ' . $e->getMessage());
            $tracks = collect();
            $clusters = collect();
            return view('admin.teachercrud.create', compact('tracks', 'clusters'));
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'empcode' => [
                    'required',
                    'string',
                    'max:25',
                    'unique:employees,employee_code',
                    'regex:/^[a-zA-Z0-9]{1,25}$/',
                ],
                'fname' => [
                    'required',
                    'string',
                    'min:2',
                    'max:50',
                    'regex:/^[\p{L}\s.\-ñÑ]+$/u',
                ],
                'mname' => [
                    'nullable',
                    'string',
                    'min:2',
                    'max:50',
                    'regex:/^[\p{L}\s.\-ñÑ]+$/u',
                ],
                'lname' => [
                    'required',
                    'string',
                    'min:2',
                    'max:50',
                    'regex:/^[\p{L}\s.\-ñÑ]+$/u',
                ],
                'suf' => [
                    'nullable',
                    'string',
                    'max:10',
                    'regex:/^[\p{L}\s\.]+$/u',
                ],
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    'unique:users,email',
                ],
                'specialization' => [
                    'nullable',
                    'string',
                    'max:100',
                ],
                'cluster_id' => [
                    'nullable',
                    'exists:cluster,id',
                ],
                'password' => ['required', 'string', 'min:8'],
            ],
            [ // Custom error for empcode and patterns
                'empcode.regex' => 'Employee code must be alphanumeric and up to 25 characters.',
                'fname.regex' => 'First name: letters, space, hyphen, dot, and enye only.',
                'mname.regex' => 'Middle name: letters, space, hyphen, dot, and enye only.',
                'lname.regex' => 'Last name: letters, space, hyphen, dot, and enye only.',
                'suf.regex' => 'Suffix may only contain letters, spaces, and periods (e.g., Jr., Sr., III).',
                // 'email.regex' => 'Email must be a gmail.com address.',
            ]
        );

        $user = User::create([
            'email' => $validated['email'],
            'role_id' => 2,
            'password' => bcrypt($request->password), // ✅ hashed
        ]);

        Employee::create([
            'employee_code' => $validated['empcode'],
            'first_name' => $validated['fname'],
            'middle_name' => $validated['mname'] ?? null,
            'last_name' => $validated['lname'],
            'suffix' => $validated['suf'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'cluster_id' => $validated['cluster_id'] ?? null,
            'user_id' => $user->id,
        ]);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher created successfully!');
    }

    public function edit(Employee $teacher)
    {
        try {
            $tracks = \App\Models\Track::all();
            $clusters = \App\Models\Cluster::active()
                ->with('track')
                ->get();
            return view('admin.teachercrud.edit', compact('teacher', 'tracks', 'clusters'));
        } catch (\Exception $e) {
            \Log::error('Error in TeacherController@edit: ' . $e->getMessage());
            $tracks = collect();
            $clusters = collect();
            return view('admin.teachercrud.edit', compact('teacher', 'tracks', 'clusters'));
        }
    }

    public function update(Request $request, Employee $teacher)
    {
        $validated = $request->validate(
            [
                'fname' => [
                    'required',
                    'string',
                    'min:2',
                    'max:50',
                    'regex:/^[\p{L}\s.\-ñÑ]+$/u',
                ],
                'mname' => [
                    'nullable',
                    'string',
                    'min:2',
                    'max:50',
                    'regex:/^[\p{L}\s.\-ñÑ]+$/u',
                ],
                'lname' => [
                    'required',
                    'string',
                    'min:2',
                    'max:50',
                    'regex:/^[\p{L}\s.\-ñÑ]+$/u',
                ],
                'suf' => [
                    'nullable',
                    'string',
                    'max:10',
                    'regex:/^[\p{L}\s]+$/u',
                ],
                'specialization' => [
                    'nullable',
                    'string',
                    'max:100',
                ],
                'track_id' => [
                    'nullable',
                    'exists:track,id',
                ],
                'cluster_id' => [
                    'nullable',
                    'exists:cluster,id',
                ],
            ],
            [
                'fname.regex' => 'First name: letters, space, hyphen, dot, and enye only.',
                'mname.regex' => 'Middle name: letters, space, hyphen, dot, and enye only.',
                'lname.regex' => 'Last name: letters, space, hyphen, dot, and enye only.',
                'suf.regex' => 'Suffix: letters and spaces only.',
            ]
        );

        $teacher->update([
            'first_name' => $validated['fname'],
            'middle_name' => $validated['mname'] ?? null,
            'last_name' => $validated['lname'],
            'suffix' => $validated['suf'] ?? null,
            'specialization' => $validated['specialization'] ?? null,
            'cluster_id' => $validated['cluster_id'] ?? null,
        ]);

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated successfully!');
    }

    public function destroy(Employee $teacher)
    {
        try {
            // If the teacher has a related user, delete that user first
            if ($teacher->user) {
                $teacher->user->delete();
            }

            $teacher->delete();

            // ✅ Success toast trigger
            return redirect()
                ->route('admin.teachers.index')
                ->with('success', 'Teacher deleted successfully.');
        } catch (\Throwable $e) {
            // ❌ Error toast trigger
            return redirect()
                ->route('admin.teachers.index')
                ->with('error', 'Failed to delete teacher. Please try again.');
        }
    }

    public function employeeSettings(Request $request)
    {
        $query = Employee::with('user');
        if ($request->filled('search')) {
            $q = $request->input('search');
            $query->where(function ($sub) use ($q) {
                $sub->where('employee_code', 'like', "%{$q}%")
                    ->orWhere('first_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%");
            });
        }
        $employees = $query->paginate(15)->withQueryString();

        $roles = Role::all();

        return view('admin.settings.teachersettings', compact('employees', 'roles'));
    }

    public function resetEmployeePasswords(Request $request)
    {
        $request->validate([
            'teacher_id'   => 'required|exists:employees,id',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $employee = Employee::findOrFail($request->teacher_id);

        if (! $employee->user) {
            return response()->json(['message' => 'No linked user account for this teacher.'], 404);
        }

        $employee->user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return response()->json(['message' => 'Password reset successfully.']);
    }


    public function teacherSettings(Request $request)
    {
        $query = Employee::with('user');
        if ($request->filled('search')) {
            $q = $request->input('search');
            $query->where(function ($sub) use ($q) {
                $sub->where('employee_code', 'like', "%{$q}%")
                    ->orWhere('first_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%");
            });
        }
        $employees = $query->paginate(15)->withQueryString();

        $roles = Role::all();

        return view('admin.settings.teachersettings', compact('employees', 'roles'));
    }

    public function updateRole(Request $request, Employee $employee)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'user_password' => 'required|string',
        ]);

        // Password check of the currently logged in user
        if (! \Hash::check($request->input('user_password'), auth()->user()->password)) {
            return back()->with('error', 'Password verification failed.');
        }

        $user = $employee->user;
        if (! $user) {
            return back()->with('error', 'User not found.');
        }

        // Update role_id in users table
        $user->role_id = $request->role_id;
        $user->save();

        // Optionally update Spatie roles
        $spatieRole = \Spatie\Permission\Models\Role::find($request->role_id);
        if ($spatieRole) {
            $user->syncRoles([$spatieRole->name]);
        }

        return back()->with('success', 'Role updated successfully.');
    }

public function consolidatedGrades(Request $request)
{
    try {
        // --- 1️⃣ Auth / Teacher Context ---------------------------------------
        $teacherUser = $request->user();
        $employee    = $teacherUser?->employee;

        if (! $employee) {
            \Log::error('🚫 [ConsolidatedGrades] No employee record linked to user.', [
                'user_id' => $teacherUser?->id,
            ]);
            abort(403, 'Unauthorized — no linked employee record.');
        }

        // --- 2️⃣ Academic Year / Filters -------------------------------------
        $currentAY = \App\Models\AcademicYear::getCurrentAcademicYear();
        if (! $currentAY) {
            \Log::error('⚠️ [ConsolidatedGrades] No current academic year found.');
            abort(500, 'System has no active academic year.');
        }

        $semester = (int) $request->input('semester', 1);
        $quarter  = (int) $request->input('quarter', 1);

        \Log::info('🟢 [ConsolidatedGrades] Start', [
            'teacher_user_id' => $teacherUser->id,
            'employee_id'     => $employee->id,
            'academic_year_id'=> $currentAY->id,
            'semester'        => $semester,
            'quarter'         => $quarter,
        ]);

        // --- 3️⃣ Adviser’s Section -------------------------------------------
        $section = \App\Models\Section::with('academicYear')
            ->where('adviser_id', $employee->id)
            ->where('academic_year_id', $currentAY->id)
            ->first();

        if (! $section) {
            \Log::warning('⚠️ [ConsolidatedGrades] Adviser has no advisory section.', [
                'employee_id' => $employee->id,
                'academic_year_id' => $currentAY->id,
            ]);
            return back()->withErrors('No advisory section found for your account.');
        }

        \Log::info('🧩 [ConsolidatedGrades] Adviser Section Found', [
            'section_id'   => $section->id,
            'section_name' => $section->name,
            'academic_year_label' => $section->academicYear?->year_label,
            'semester' => $semester,
        ]);

        // --- 4️⃣ Officially enrolled students in that section/semester -------
        $studentIds = \App\Models\StudentSectionAssignment::query()
            ->where('section_id', $section->id)
            ->where('academic_year_id', $currentAY->id)
            ->where('semester', $semester)
            ->distinct()
            ->pluck('student_id');

        if ($studentIds->isEmpty()) {
            \Log::warning('⚠️ [ConsolidatedGrades] No enrolled students.', [
                'section_id' => $section->id,
                'ay' => $currentAY->id,
                'semester' => $semester,
            ]);
            return back()->withErrors('No enrolled students found for this section/semester.');
        }

        $students = \App\Models\Student::with([
            'awards',
            'sectionAssignments' => fn($q) =>
                $q->where('section_id', $section->id)
                  ->where('academic_year_id', $currentAY->id)
                  ->where('semester', $semester),
        ])
            ->whereIn('id', $studentIds)
            ->orderBy('last_name')
            ->get();

        \Log::info('🎓 [ConsolidatedGrades] Enrolled Students', [
            'count' => $students->count(),
            'sample_students' => $students->take(5)->pluck('full_name')->toArray(),
        ]);

        // --- 5️⃣ Subjects actually enrolled by these students ----------------
        $studentSubjects = \App\Models\StudentSubjectAssignment::with([
                'assignedSubject.subject',
                'assignedSubject.employee',
            ])
            ->whereIn('student_id', $studentIds)
            ->where('academic_year_id', $currentAY->id)
            ->where('semester', $semester)
            ->get();

        $subjects = $studentSubjects->pluck('assignedSubject')->filter()->unique('id')->values();

        \Log::info('📚 [ConsolidatedGrades] Subjects Loaded from Enrollments', [
            'student_subject_records' => $studentSubjects->count(),
            'unique_subjects' => $subjects->count(),
            'sample_subjects' => $subjects->take(5)->map(fn($sub) => [
                'id' => $sub->id,
                'name' => optional($sub->subject)->name,
            ]),
        ]);

        // --- 6️⃣ Data summary / Confirm --------------------------------------
        \Log::info('✅ [ConsolidatedGrades] Final Data Summary', [
            'section' => $section->name,
            'ay_id' => $currentAY->id,
            'semester' => $semester,
            'quarter' => $quarter,
            'students_count' => $students->count(),
            'subjects_count' => $subjects->count(),
        ]);

        // --- 7️⃣ Return consolidated view ------------------------------------
        return view('teacher.consolidated', compact(
            'students',
            'subjects',
            'section',
            'quarter',
            'semester'
        ));
    }

    catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        \Log::error('Section not found while loading ConsolidatedGrades.', [
            'error' => $e->getMessage(),
        ]);
        return back()->withErrors('Section not found.');
    } catch (\Throwable $e) {
        \Log::error('❌ [ConsolidatedGrades] Unexpected error', [
            'user_id' => auth()->id(),
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);
        return back()->withErrors('An unexpected error occurred. Please contact the administrator.');
    }
}

    public function printPreview(Request $request)
    {
        try {
            // --- 1️⃣ Auth / context ---------------------------------------------
            $teacherUser = $request->user();
            $employee = $teacherUser?->employee;

            if (! $employee) {
                \Log::error('🚫 [PrintPreview] No employee record linked to user.', [
                    'user_id' => $teacherUser?->id,
                ]);
                abort(403, 'Unauthorized — no linked employee record.');
            }

            $currentAY = \App\Models\AcademicYear::getCurrentAcademicYear();
            if (! $currentAY) {
                \Log::error('⚠️ [PrintPreview] No current academic year in config.');
                abort(500, 'Academic year configuration missing.');
            }

            $semester = (int) $request->get('semester', 1);
            $quarter = (int) $request->get('quarter', 1);

            \Log::info('🟢 [PrintPreview] Start', [
                'employee_id' => $employee->id,
                'academic_year_id' => $currentAY->id,
                'semester' => $semester,
                'quarter' => $quarter,
            ]);

            // --- 2️⃣ Adviser’s section for current AY ---------------------------
            $section = \App\Models\Section::with('academicYear')
                ->where('adviser_id', $employee->id)
                ->where('academic_year_id', $currentAY->id)
                ->first();

            if (! $section) {
                \Log::warning('⚠️ [PrintPreview] Adviser has no assigned section', [
                    'employee_id' => $employee->id,
                    'academic_year_id' => $currentAY->id,
                ]);

                return back()->withErrors('No advisory section found for this teacher.');
            }

            \Log::info('🧩 [PrintPreview] Adviser Section Found', [
                'section_id' => $section->id,
                'section_name' => $section->name,
                'level' => $section->level ?? null,
                'track' => $section->track ?? null,
                'strand' => $section->strand ?? null,
                'academic_year_label' => $section->academicYear?->year_label,
                'semester' => $semester,
            ]);

            // --- 3️⃣ Students officially assigned to this section & semester ----
            $studentIds = \App\Models\StudentSectionAssignment::query()
                ->where('section_id', $section->id)
                ->where('academic_year_id', $currentAY->id)
                ->where('semester', $semester)
                ->distinct()
                ->pluck('student_id');

            if ($studentIds->isEmpty()) {
                \Log::warning('⚠️ [PrintPreview] No students enrolled in this section/semester.', [
                    'section_id' => $section->id,
                    'ay' => $currentAY->id,
                    'semester' => $semester,
                ]);

                return back()->withErrors('No students enrolled for this term.');
            }

            $students = \App\Models\Student::whereIn('id', $studentIds)
                ->orderBy('last_name')
                ->get();

            \Log::info('🎓 [PrintPreview] Enrolled Students', [
                'students_count' => $students->count(),
                'sample_students' => $students->take(5)->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => "{$s->last_name}, {$s->first_name}",
                ]),
            ]);

            // --- 4️⃣ Subjects those students are actually enrolled in --------------------
            $studentSubjects = \App\Models\StudentSubjectAssignment::with([
                'assignedSubject.subject',
                'assignedSubject.cluster',
                'assignedSubject.track',
                'assignedSubject.employee',
            ])
                ->whereIn('student_id', $studentIds)
                ->where('academic_year_id', $currentAY->id)
                ->where('semester', $semester)
                ->get();

            $subjects = $studentSubjects
                ->pluck('assignedSubject')
                ->filter()
                ->unique('id')
                ->values();

            \Log::info('📚 [PrintPreview] Subjects based on student enrollments', [
                'total_student_subject_records' => $studentSubjects->count(),
                'unique_subject_count' => $subjects->count(),
                'sample_subjects' => $subjects->take(5)->map(fn ($sub) => [
                    'assigned_subject_id' => $sub->id,
                    'subject_name' => optional($sub->subject)->name,
                ]),
            ]);

            // --- 5️⃣ Summary -----------------------------------------------------
            \Log::info('✅ [PrintPreview] Consolidated data ready', [
                'section_id' => $section->id,
                'section_name' => $section->name,
                'academic_year_id' => $currentAY->id,
                'semester' => $semester,
                'quarter' => $quarter,
                'students_count' => $students->count(),
                'subjects_count' => $subjects->count(),
            ]);

            // --- 6️⃣ Render consolidated view ------------------------------------
            return view('teacher.consolidated_pdf', compact(
                'students',
                'subjects',
                'section',
                'quarter',
                'semester'
            ));
        }

        // --- Error Handling ------------------------------------------------------
        catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error('Section not found for PrintPreview', ['error' => $e->getMessage()]);

            return back()->withErrors('Section not found.');
        } catch (\Throwable $e) {
            \Log::error('❌ [PrintPreview] Unexpected error', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors('An unexpected error occurred. Please contact the administrator.');
        }
    }

    /**
     * Export Consolidated Grades – PDF download (enrolled students only).
     */
    public function exportGradesPDF(Request $request)
    {
        $employeeId = auth()->user()->employee->id;
        $currentAY = \App\Models\AcademicYear::getCurrentAcademicYear();
        $semester = (int) $request->get('semester', 1);
        $quarter = (int) $request->get('quarter', 1);

        \Log::info('🟦 [ExportGradesPDF] — Start', [
            'employee_id' => $employeeId,
            'academic_year_id' => $currentAY->id,
            'semester' => $semester,
            'quarter' => $quarter,
        ]);

        // 1️⃣ Adviser’s section
        $section = \App\Models\Section::with('academicYear')
            ->where('adviser_id', $employeeId)
            ->where('academic_year_id', $currentAY->id)
            ->firstOrFail();

        \Log::info('🧩 [ExportGradesPDF] Adviser Section Details', [
            'section_id' => $section->id,
            'section_name' => $section->name,
            'level' => $section->level ?? null,
            'track' => $section->track ?? null,
            'strand' => $section->strand ?? null,
            'academic_year' => optional($section->academicYear)->year ?? 'N/A',
            'semester' => $semester,
        ]);

        // 2️⃣ Section assignments
        $studentAssignments = \App\Models\StudentSectionAssignment::query()
            ->where('section_id', $section->id)
            ->where('academic_year_id', $currentAY->id)
            ->where('semester', $semester)
            ->get();
        $studentIds = $studentAssignments->pluck('student_id')->unique();

        \Log::info('👥 [ExportGradesPDF] Student Assignments Loaded', [
            'assignment_count' => $studentAssignments->count(),
            'distinct_student_count' => $studentIds->count(),
            'sample_assignments' => $studentAssignments->take(5)->map(function ($a) {
                return [
                    'student_id' => $a->student_id,
                    'academic_year_id' => $a->academic_year_id,
                    'semester' => $a->semester,
                ];
            }),
        ]);

        // 3️⃣ Retrieve students
        $students = \App\Models\Student::whereIn('id', $studentIds)
            ->orderBy('last_name')
            ->get();

        \Log::info('🎓 [ExportGradesPDF] Enrolled Students Summary', [
            'total_students_found' => $students->count(),
            'missing_students_from_assignment' => $studentIds->diff($students->pluck('id'))->values()->toArray(),
            'student_sample' => $students->take(5)->map(function ($s) {
                return [
                    'id' => $s->id,
                    'full_name' => "{$s->last_name}, {$s->first_name}",
                    'lrn' => $s->lrn ?? 'N/A',
                    'gender' => $s->gender ?? 'N/A',
                ];
            }),
        ]);

        // 4️⃣ Subjects
        $sectionSubjects = \App\Models\SectionSubject::with('assignedSubject.subject')
            ->where('section_id', $section->id)
            ->where('academic_year_id', $currentAY->id)
            ->where('semester', $semester)
            ->get();
        $subjects = $sectionSubjects->pluck('assignedSubject')->filter()->unique('id')->values();

        \Log::info('📚 [ExportGradesPDF] Subjects Loaded', [
            'section_subject_count' => $sectionSubjects->count(),
            'unique_subjects_count' => $subjects->count(),
            'section_subject_sample' => $sectionSubjects->take(5)->map(function ($ss) {
                return [
                    'section_subject_id' => $ss->id,
                    'assigned_subject_id' => optional($ss->assignedSubject)->id,
                    'subject_name' => optional(optional($ss->assignedSubject)->subject)->name,
                ];
            }),
            'unique_subjects_sample' => $subjects->take(5)->map(function ($subj) {
                return [
                    'id' => $subj->id,
                    'subject_name' => optional($subj->subject)->name,
                ];
            }),
        ]);

        \Log::info('📘 [ExportGradesPDF] Ready to Generate PDF', [
            'section' => $section->name,
            'academic_year' => $currentAY->id,
            'semester' => $semester,
            'quarter' => $quarter,
            'students_count' => $students->count(),
            'subjects_count' => $subjects->count(),
        ]);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'teacher.consolidated_pdf',
            compact('students', 'subjects', 'section', 'quarter', 'semester')
        )->setPaper('A4', 'landscape');

        \Log::info('📥 [ExportGradesPDF] PDF Generated Successfully', [
            'filename' => "Consolidated_Grades_Section_{$section->name}.pdf",
            'students_included' => $students->count(),
            'subjects_included' => $subjects->count(),
        ]);

        return $pdf->download("Consolidated_Grades_Section_{$section->name}.pdf");
    }

    public function advisoryList(Request $request)
    {
        try {
            // --- 0. Auth setup ----------------------------------------------------
            $teacherUser = $request->user();
            $teacher = $teacherUser->employee ?? null;

            \Log::info('TeacherController@advisoryList called', [
                'user_id' => $teacherUser?->id,
                'employee_id' => $teacher?->id,
            ]);

            if (! $teacher) {
                abort(403, 'Unauthorized — no linked employee record.');
            }

            // --- 1. Academic years for filters ------------------------------------
            $academicYears = \App\Models\AcademicYear::orderByDesc('id')->get();

            // --- 2. Determine the active AY ---------------------------------------
            $selectedAcademicYearId = $request->input('academic_year_id');
            if ($selectedAcademicYearId) {
                $activeAcademicYear = \App\Models\AcademicYear::find($selectedAcademicYearId);
            } else {
                $activeAcademicYear = \App\Models\AcademicYear::getCurrentAcademicYear();
            }
            $activeAcademicYearId = $activeAcademicYear?->id;

            if (! $activeAcademicYearId) {
                \Log::warning('No active academic year resolved.');

                return back()->withErrors('No active academic year found.');
            }

            // --- 3. Determine semester -------------------------------------------
            $currentSemester = (int) ($request->input('semester') ?? 1);

            \Log::info('Resolved AY & semester', [
                'activeAcademicYearId' => $activeAcademicYearId,
                'semester' => $currentSemester,
            ]);

            // --- 4. Find adviser’s section for that AY ----------------------------
            $section = \App\Models\Section::with(['academicYear', 'adviser'])
                ->where('adviser_id', $teacher->id)
                ->where('academic_year_id', $activeAcademicYearId)
                ->first();

            if (! $section) {
                \Log::warning('No advisory section found for teacher', [
                    'teacher_id' => $teacher->id,
                    'academic_year_id' => $activeAcademicYearId,
                ]);

                return view('teacher.advisory-list', [
                    'section' => null,
                    'students' => collect(),
                    'academicYears' => $academicYears,
                    'activeAcademicYearId' => $activeAcademicYearId,
                    'currentSemester' => $currentSemester,
                ]);
            }

            \Log::info('Advisory section loaded', [
                'section_id' => $section->id,
                'section_name' => $section->name,
                'academic_year_label' => $section->academicYear?->year_label,
            ]);

            // --- 5. Enrolled students (true official) -----------------------------
            $studentIds = \App\Models\StudentSectionAssignment::query()
                ->where('section_id', $section->id)
                ->where('academic_year_id', $activeAcademicYearId)
                ->where('semester', $currentSemester)
                ->distinct()
                ->pluck('student_id');

            $students = \App\Models\Student::with([
                'awards' => fn ($q) => $q->where('academic_year_id', $activeAcademicYearId),
                'sectionAssignments' => fn ($q) => $q
                    ->where('academic_year_id', $activeAcademicYearId)
                    ->where('section_id', $section->id)
                    ->where('semester', $currentSemester),
            ])
                ->whereIn('id', $studentIds)
                ->orderBy('last_name')
                ->get();

            \Log::info('Students fetched for advisory section', [
                'section_id' => $section->id,
                'students_count' => $students->count(),
                'sample_students' => $students->take(5)->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => "{$s->last_name}, {$s->first_name}",
                    'awards_count' => $s->awards->count(),
                ]),
            ]);

            // --- 6. Optional: Section subjects ------------------------------------
            $sectionSubjects = \App\Models\SectionSubject::with([
                'assignedSubject.subject',
                'employee',
            ])
                ->where('section_id', $section->id)
                ->where('academic_year_id', $activeAcademicYearId)
                ->where('semester', $currentSemester)
                ->get();

            \Log::info('Section subjects loaded', [
                'count' => $sectionSubjects->count(),
            ]);

            // --- 7. Return view ---------------------------------------------------
            return view('teacher.advisory-list', [
                'section' => $section,
                'students' => $students,
                'sectionSubjects' => $sectionSubjects,
                'academicYears' => $academicYears,
                'activeAcademicYearId' => $activeAcademicYearId,
                'currentSemester' => $currentSemester,
            ]);
        }

        // --- Error Handling -------------------------------------------------------
        catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error('Section not found during advisory list load');

            return back()->withErrors('Section not found.');
        } catch (\Throwable $e) {
            \Log::error('Error loading advisory list', [
                'user_id' => $request->user()->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors('An unexpected error occurred. Please contact the administrator.');
        }
    }
}
