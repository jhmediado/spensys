<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Cluster;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Track;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    /**
     * Get the route prefix based on the current route (admin or registrar).
     */
    protected function routePrefix()
    {
        if (request()->routeIs('admin.*')) {
            return 'admin.students.';
        } else {
            return 'registrar.students.';
        }
    }

   public function exportPdff()
{
    ini_set('memory_limit', '1024M');
    set_time_limit(300);

    try {
        Log::info('PDF export initiated.', [
            'user_id' => auth()->id(),
            'timestamp' => now()->toDateTimeString(),
        ]);

        $currentAcademicYear = \App\Models\AcademicYear::getCurrentAcademicYear();
        if (!$currentAcademicYear) {
            return back()->with('error', 'No active academic year found.');
        }
        $currentAcademicYearId = $currentAcademicYear->id;

       $students = \DB::table('student_enrollments as se')
    ->join('students as s', 's.id', '=', 'se.student_id')
    ->leftJoin('track as t', 't.id', '=', 'se.track_id')
    ->leftJoin('cluster as c', 'c.id', '=', 'se.cluster_id')
    ->leftJoin('student_section_assignments as ssa', function ($join) use ($currentAcademicYearId) {
        $join->on('ssa.student_id', '=', 's.id')
             ->where('ssa.academic_year_id', '=', $currentAcademicYearId);
    })
    ->leftJoin('sections as sec', function ($join) use ($currentAcademicYearId) {
        $join->on('sec.id', '=', 'ssa.section_id')
             ->where('sec.academic_year_id', '=', $currentAcademicYearId);
    })
    ->where('se.academic_year_id', $currentAcademicYearId)
    ->where('se.is_enrolled', 1)
    ->whereNull('s.deleted_at')
    ->select(
        's.LRN',
        \DB::raw("CONCAT(s.last_name, ', ', s.first_name, CASE WHEN s.middle_name IS NOT NULL AND s.middle_name != '' THEN CONCAT(' ', s.middle_name) ELSE '' END, CASE WHEN s.suffix IS NOT NULL AND s.suffix != '' THEN CONCAT(' ', s.suffix) ELSE '' END) AS full_name"),
        'se.grade_level',
        \DB::raw("COALESCE(t.name, 'Not Assigned') AS track"),
        \DB::raw("COALESCE(c.name, 'Not Assigned') AS strand"),
        \DB::raw("COALESCE(sec.name, CONCAT('Grade ', se.grade_level, ' - Unassigned')) AS section"),
        's.sex AS gender'
    )
    ->orderBy('se.grade_level')
    ->orderBy('sec.name')
    ->orderBy('s.last_name')
    ->orderBy('s.first_name')
    ->get();

        // Check if we have students
        if ($students->isEmpty()) {
            return back()->with('error', 'No enrolled students found to export.');
        }

        // ✅ Group students by section with proper handling
        $groupedBySection = $students->groupBy(function($student) {
            return $student->section ?: 'Unassigned Section';
        });

        Log::info('PDF data prepared', [
            'total_students' => $students->count(),
            'sections' => $groupedBySection->keys()->toArray(),
        ]);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.studentcrud.student_pdf_grouped', [
            'groupedBySection' => $groupedBySection,
            'academic_year' => $currentAcademicYear->name ?? 'Academic Year ' . $currentAcademicYearId,
        ])->setPaper('a4', 'landscape');

        $filename = 'enrolled_students_by_section_'.now()->format('Y_m_d_His').'.pdf';

        Log::info('PDF export completed successfully.', [
            'file_name' => $filename,
            'user_id' => auth()->id(),
            'student_count' => $students->count(),
        ]);

        return $pdf->download($filename);

    } catch (\Exception $e) {
        Log::error('PDF export failed!', [
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString(),
        ]);

        return back()->with('error', 'An error occurred while generating the PDF.');
    }
}

    public function index(Request $request)
    {
        $query = Student::whereNull('deleted_at');
        // Only show enrolled students and not graduated
        $query->where(function($q) {
                  $q->where('is_graduated', 0)->orWhereNull('is_graduated');
              })
              ->whereHas('enrollments', function($q) {
                  $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                  if ($currentYear) {
                      $q->where('academic_year_id', $currentYear->id)
                        ->where('is_enrolled', true);
                  }
              });
       
        $is_searching_by_cluster = false;

        // 🔍 Search
        if ($search = $request->input('search')) {
            $is_searching_by_cluster = true;

            $query
                ->leftJoin('student_enrollments', 'students.id', '=', 'student_enrollments.student_id')
                ->leftJoin('cluster', 'student_enrollments.cluster_id', '=', 'cluster.id')
                ->where(function ($q) use ($search) {
                    $q->where('students.first_name', 'LIKE', "%{$search}%")
                        ->orWhere('students.last_name', 'LIKE', "%{$search}%")
                        ->orWhere('students.LRN', 'LIKE', "%{$search}%")
                        ->orWhere('cluster.name', 'LIKE', "%{$search}%")
                        ->orWhere('student_enrollments.grade_level', 'LIKE', "%{$search}%");
                })
                ->select('students.*');
        }

        // Removed is_passed filter since this page only shows enrolled students

        // 🎓 Filter: current_grade_level
        if ($request->filled('grade_level')) {
            $query->where('students.current_grade_level', $request->grade_level);
        }

        // 🚻 Filter: sex
        if ($sex = $request->input('sex')) {
            $query->where('students.sex', $sex);
        }

        // 🎯 Filter: track
        if ($track_id = $request->input('track_id')) {
            if (!$is_searching_by_cluster) {
                $query->leftJoin('student_enrollments', 'students.id', '=', 'student_enrollments.student_id');
                $is_searching_by_cluster = true;
            }
            $query->where('student_enrollments.track_id', $track_id);
        }

        // 📚 Filter: cluster
        if ($cluster_id = $request->input('cluster_id')) {
            if (!$is_searching_by_cluster) {
                $query->leftJoin('student_enrollments', 'students.id', '=', 'student_enrollments.student_id');
                $is_searching_by_cluster = true;
            }
            $query->where('student_enrollments.cluster_id', $cluster_id);
        }

        // 👶 Filter: age
        if ($age = $request->input('age')) {
            $query->where('students.age', $age);
        }

        // 📊 Sorting
        $sort = $request->input('sort', 'students.id');
        $direction = $request->input('direction', 'asc');

        if ($sort === 'id') {
            $sort = 'students.id';
        } elseif ($sort === 'grade_level') {
            // 🛠 Map to correct column name
            $sort = 'student_enrollments.grade_level';
        }

        if ($sort === 'cluster') {
            if (! $is_searching_by_cluster) {
                $query
                    ->leftJoin('student_enrollments', 'students.id', '=', 'student_enrollments.student_id')
                    ->leftJoin('cluster', 'student_enrollments.cluster_id', '=', 'cluster.id');
            }

            $query->orderBy('cluster.name', $direction)
                ->select('students.*');
        } elseif (
            in_array($sort, ['students.id', 'student_enrollments.grade_level'])
            || \Schema::hasColumn('students', str_replace('students.', '', $sort))
        ) {
            $query->orderBy($sort, $direction);

            if ($is_searching_by_cluster) {
                $query->select('students.*');
            }
        } else {
            $query->orderBy('students.id', 'asc');
        }

        // 📄 Pagination
        $perPage = (int) $request->input('per_page', 5);
        $students = $query->paginate($perPage)->withQueryString();

        // 📚 Load supporting data
        $tracks = \App\Models\Track::all(['id', 'name']);
        $clusters = Cluster::active()
            ->select('id', 'name', 'track_id')
            ->orderBy('name')
            ->get();

        return view('admin.student', compact('students', 'perPage', 'tracks', 'clusters'));
    }

    public function create()
    {
        $tracks = \App\Models\Track::all(); // id, name
        $clusters = Cluster::active()
            ->with('track')
            ->orderBy('name')
            ->get();
        $context = request()->routeIs('admin.*') ? 'admin' : 'registrar';

        return view('admin.studentcrud.create', compact('tracks', 'clusters'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lrn' => ['required', 'digits:12', 'unique:students,LRN'],
            'fname' => ['required', 'min:2', 'max:50', 'regex:/^[\pL\s.\-ñÑ]+$/u'],
            'mname' => ['nullable', 'min:2', 'max:50', 'regex:/^[\pL\s.\-ñÑ]+$/u'],
            'lname' => ['required', 'min:2', 'max:50', 'regex:/^[\pL\s.\-ñÑ]+$/u'],
            'suffix' => ['nullable', 'max:10', 'regex:/^[\pL\s]+$/u'],
            'sex' => ['required', Rule::in(['Male', 'Female'])],
            'track_id' => ['required', 'exists:track,id'],
            'cluster_id' => [
                'required',
                Rule::exists('cluster', 'id')->where('is_active', true),
            ],
            'grade_level' => ['required', Rule::in([11, 12])],
            'email' => ['required', 'email', 'unique:users,email'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'age' => ['required', 'integer', 'min:1', 'max:100'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'lrn.required' => 'LRN is required.',
            'lrn.digits' => 'LRN must be 12 digits.',
            'lrn.unique' => 'This LRN is already registered in the system. Please check the LRN and try again.',
            'fname.required' => 'First name is required.',
            'lname.required' => 'Last name is required.',
            'sex.required' => 'Sex is required.',
            'track_id.required' => 'Track is required.',
            'cluster_id.required' => 'Cluster is required.',
            'grade_level.required' => 'Grade Level is required.',
            'email.required' => 'Email is required.',
            'password.required' => 'Password is required.',
        ]);

        // ✅ 1. Check current academic year
        $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
        if (! $currentAcademicYear) {
            return back()->withErrors(['academic_year_id' => 'No academic year is currently active. Please contact admin.']);
        }

        // ✅ 2. Create User (student account)
        $user = User::create([
            'email' => $validated['email'],
            'role_id' => 3, // student
            'password' => Hash::make($validated['password']),
        ]);

        // ✅ 3. Generate unique enrollment number
        do {
            $enrollment_number = 'ENR'.strtoupper(bin2hex(random_bytes(4)));
        } while (StudentEnrollment::where('enrollment_number', $enrollment_number)->exists());

        Log::debug('🔹 Generated enrollment number', ['enrollment' => $enrollment_number]);

        // ✅ 4. Create Student basic record
        try {
            $student = Student::create([
                'user_id' => $user->id,
                'LRN' => $validated['lrn'],
                'first_name' => $validated['fname'],
                'middle_name' => $validated['mname'] ?? null,
                'last_name' => $validated['lname'],
                'suffix' => $validated['suffix'] ?? null,
                'sex' => $validated['sex'],
                'date_of_birth' => $validated['date_of_birth'],
                'age' => $validated['age'],
                'is_passed' => null,
                'current_grade_level' => $validated['grade_level'],
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle duplicate LRN constraint violation
            if ($e->errorInfo[1] == 1062) {
                $user->delete(); // Clean up the created user
                return back()->withErrors(['lrn' => 'This LRN is already registered in the system. Please check the LRN and try again.'])->withInput();
            }
            throw $e; // Re-throw if it's a different error
        }

        Log::info('✅ Student record created', ['student' => $student->toArray()]);

        // ✅ 5. Create Enrollment record
        $track = Track::find($validated['track_id']);
        $cluster = Cluster::active()->find($validated['cluster_id']);

        if (! $cluster) {
            return back()->withErrors([
                'cluster_id' => 'Selected cluster is inactive or invalid.',
            ]);
        }

        if (! $track || ! $cluster) {
            return back()->withErrors(['cluster_id' => 'Selected track or cluster not found.']);
        }

        StudentEnrollment::create([
            'student_id' => $student->id,
            'academic_year_id' => $currentAcademicYear->id,
            'grade_level' => $validated['grade_level'],
            'track_id' => $track->id,
            'cluster_id' => $cluster->id,
            'enrollment_number' => $enrollment_number,
            'learner_status' => null,
            'is_enrolled' => null,
            'rank' => null,
        ]);

        // ✅ 6. Assign student role if Spatie roles package is used
        if (method_exists($user, 'assignRole')) {
            $user->assignRole('student');
        }

        Log::info('✅ Student enrollment created successfully', [
            'student_id' => $student->id,
            'enrollment_number' => $enrollment_number,
        ]);

        // ✅ 7. Redirect back with success message
        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student account created successfully! The student can now log in using their email and password, and must verify their email address to activate the account.');
    }

    public function show(Student $student)
    {
        $student->load([
            'parents',
            'user',
            'requirements',
            'currentSectionAssignment.section',
            'track',
            'cluster'
        ]);

        // Get current enrollment with track and cluster
        $currentAcademicYear = \App\Models\AcademicYear::getCurrentAcademicYear();
        $currentEnrollment = $student->enrollments()
            ->with(['track', 'cluster'])
            ->where('academic_year_id', $currentAcademicYear?->id)
            ->first();

        // If no current year enrollment, get the latest enrollment
        if (!$currentEnrollment) {
            $currentEnrollment = $student->enrollments()
                ->with(['track', 'cluster'])
                ->latest()
                ->first();
        }

        return view('admin.studentcrud.show', compact('student', 'currentEnrollment'));
    }

    public function edit(Student $student)
    {
        // Eager‑load everything you’ll display in the view
        $student->load([
            'currentEnrollment',
            'currentEnrollment.track',
            'currentEnrollment.cluster',
            'currentSectionAssignment.section',
            // Historical data for grades
            'subjectAssignments.subject',
            'subjectAssignments.academicYear',
            'enrollments.academicYear',
        ]);

        $clusters = Cluster::active()
            ->with('track')
            ->orderBy('name')
            ->get();
        $tracks = Track::all();
        $sections = Section::all();

        // Optional logging for quick sanity check
        Log::info('🔍 [EDIT STUDENT] Loaded profile', [
            'student_id' => $student->id,
            'name' => $student->first_name.' '.$student->last_name,
            'subject_assignments' => $student->subjectAssignments->count(),
            'enrollments' => $student->enrollments->count(),
            'track' => optional($student->currentEnrollment->track)->name,
            'cluster' => optional($student->currentEnrollment->cluster)->name,
        ]);

        return view('admin.studentcrud.edit', compact('student', 'clusters', 'tracks', 'sections'));
    }

    public function update(Request $request, Student $student)
    {
        // ✅ Validation Rules
        $rules = [
            'first_name' => ['required', 'min:2', 'max:50', 'regex:/^[\pL\s.\-ñÑ]+$/u'],
            'middle_name' => ['nullable', 'min:2', 'max:50', 'regex:/^[\pL\s.\-ñÑ]+$/u'],
            'last_name' => ['required', 'min:2', 'max:50', 'regex:/^[\pL\s.\-ñÑ]+$/u'],
            'suffix' => ['nullable', 'max:10', 'regex:/^[\pL\s]+$/u'],

            'date_of_birth' => ['nullable', 'date'],
            'place_of_birth' => ['nullable', 'string', 'max:100'],
            'sex' => ['required', Rule::in(['Male', 'Female'])],
            'religion' => ['nullable', 'string', 'max:50'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'ip_ic' => ['nullable', 'string', 'max:50'],
            'house_address' => ['nullable', 'string', 'max:255'],
            'barangay' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'zipcode' => ['nullable', 'string', 'max:10'],

            // Parents / Guardian
            'fa_full_name' => ['nullable', 'string', 'max:100'],
            'fa_contact_num' => ['nullable', 'string', 'max:20'],
            'fa_occupation' => ['nullable', 'string', 'max:100'],
            'ma_maiden_name' => ['nullable', 'string', 'max:100'],
            'ma_contact_number' => ['nullable', 'string', 'max:20'],
            'ma_occupation' => ['nullable', 'string', 'max:100'],
            'guardian' => ['nullable', 'string', 'max:100'],
            'relationship_w_guardian' => ['nullable', 'string', 'max:50'],
            'guardian_contact_num' => ['nullable', 'string', 'max:20'],
        ];

        if ($request->routeIs('admin.*')) {
            $rules['track_id'] = ['nullable', 'exists:track,id'];
            $rules['cluster_id'] = ['nullable', 'exists:cluster,id'];
            $rules['section_id'] = ['nullable', 'exists:sections,id'];
        }

        $validated = $request->validate($rules);

        // ✅ Update student info (safe fields only)
        $student->update([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'suffix' => $validated['suffix'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'place_of_birth' => $validated['place_of_birth'] ?? null,
            'sex' => $validated['sex'],
            'religion' => $validated['religion'] ?? null,
            'contact_number' => $validated['contact_number'] ?? null,
            'ip_ic' => $validated['ip_ic'] ?? null,
            'house_address' => $validated['house_address'] ?? null,
            'barangay' => $validated['barangay'] ?? null,
            'city' => $validated['city'] ?? null,
            'province' => $validated['province'] ?? null,
            'zipcode' => $validated['zipcode'] ?? null,
        ]);

        // ✅ Handle admin track / cluster / section update
        if ($request->routeIs('admin.*')) {
            $currentAY = \App\Models\AcademicYear::getCurrentAcademicYear();
            $currentEnrollment = $student->currentEnrollment()->first();

            if (! empty($validated['section_id'])) {
                $section = \App\Models\Section::with('cluster.track')->find($validated['section_id']);
                if ($section) {
                    // 🧩 FIXED: Update enrollment, not student
                    if ($currentEnrollment) {
                        $currentEnrollment->update([
                            'track_id' => $section->cluster->track_id,
                            'cluster_id' => $section->cluster_id,
                        ]);
                    }

                    if ($currentAY) {
                        $student->sectionAssignments()->updateOrCreate(
                            [
                                'academic_year_id' => $currentAY->id,
                                'semester' => null,
                            ],
                            ['section_id' => $validated['section_id']]
                        );
                    }
                }
            } else {
                // 🧩 FIXED: Only update current enrollment, not student table
                if ($currentEnrollment) {
                    $currentEnrollment->update([
                        'track_id' => $validated['track_id'] ?? $currentEnrollment->track_id,
                        'cluster_id' => $validated['cluster_id'] ?? $currentEnrollment->cluster_id,
                    ]);
                }

                $student->sectionAssignments()->delete();
            }
        }

        // 🧩 REMOVE this: it’s redundant and caused the original error
        // $currentEnrollment->update([
        //     'track_id' => $student->track_id,
        //     'cluster_id' => $student->cluster_id,
        // ]);

        // ✅ Update parent/guardian info
        $student->parents()->updateOrCreate(
            [],
            $request->only([
                'fa_full_name',
                'fa_contact_num',
                'fa_occupation',
                'ma_maiden_name',
                'ma_contact_number',
                'ma_occupation',
                'guardian',
                'relationship_w_guardian',
                'guardian_contact_num',
            ])
        );

        return redirect()->route('admin.students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student): RedirectResponse
    {
        Log::warning('Attempting to delete student', [
            'student_id' => $student->id,
            'user_id' => $student->user_id,
            'deleted_by' => auth()->id(),
            'is_passed' => $student->is_passed,
        ]);

        try {
            // Soft delete student (regardless of enrollment status)
            $student->delete();

            // Soft delete related user if exists
            if ($student->user) {
                $student->user->delete();
            }

            Log::info('Student deleted successfully', [
                'student_id' => $student->id,
                'deleted_by' => auth()->id(),
            ]);

            $message = $student->is_passed 
                ? 'Enrolled student deleted successfully! Note: This student was officially enrolled.' 
                : 'Student deleted successfully!';

            return redirect()->route($this->routePrefix().'index')
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Error deleting student', [
                'student_id' => $student->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route($this->routePrefix().'index')
                ->with('error', 'Failed to delete student. Please try again.');
        }
    }

    // Settings (currently shown only to admin by name and blade location)
    public function settings(Request $request)
    {
        $query = Student::query();

        // General search
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                    ->orWhere('last_name', 'like', "%$search%")
                    ->orWhere('enrollment_number', 'like', "%$search%")
                    ->orWhere('LRN', 'like', "%$search%");
            });
        }

        // Sort and pagination
        $perPage = $request->input('per_page', 10); // 10 is the default rows per page

        $students = $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();

        return view('admin.settings.studentsettings', compact('students', 'perPage'));
    }

    public function resetPasswords(Request $request)
    {

        $studentIds = $request->input('students', []);
        $generatedPasswords = [];

        if (count($studentIds) > 1) {

            foreach (Student::whereIn('id', $studentIds)->get() as $student) {
                $newPass = Str::random(8);
                $student->user->password = Hash::make($newPass);
                $student->user->save();
                $generatedPasswords[] = [
                    'student' => $student,
                    'new_password' => $newPass,
                ];
            }

            return back()->with('passwords', $generatedPasswords);
        } elseif (count($studentIds) == 1) {

            $customPass = $request->input('custom_password');
            $student = Student::find($studentIds[0]);
            $newPass = $customPass ?: Str::random(8);
            $student->user->password = Hash::make($newPass);
            $student->user->save();

            return back()->with('passwords', [[
                'student' => $student,
                'new_password' => $newPass,
            ]]);
        } else {

            return back()->with('error', 'No students selected.');
        }
    }

    public function toggleIsPassed(Request $request, Student $student)
    {

        $request->validate([
            'password' => 'required|string',
            'is_passed' => 'required|boolean',
        ]);

        $user = auth()->user();

        if (! \Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Password incorrect.'], 403);
        }

        $student->is_passed = $request->is_passed;
        $student->save();

        return response()->json(['message' => 'Student "is_passed" status updated.']);
    }

    public function bulkToggleIsPassed(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
            'is_passed' => 'required',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ]);
        $user = auth()->user();

        if (! \Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Password incorrect.'], 403);
        }

        Student::whereIn('id', $request->student_ids)->update(['is_passed' => (bool) $request->is_passed]);

        return response()->json(['message' => 'Students updated.']);
    }

    public function bulkPassRequirements(Request $request)
    {
        Log::info('Bulk pass user', [
            'user' => auth()->user(),
            'given_pw' => $request->bulk_password,
            'hash_in_db' => auth()->user() ? auth()->user()->password : null,
            'hash_check' => auth()->user() ? \Hash::check($request->bulk_password, auth()->user()->password) : null,
        ]);

        // ✅ Special case: AJAX-only password check (with sentinel -1 student ID)
        if (
            ($request->ajax() || $request->wantsJson())
            && count($request->selected_students ?? []) === 1
            && (int) $request->selected_students[0] === -1
        ) {
            $request->validate([
                'selected_students' => 'required|array',
                'bulk_password' => 'required|string',
            ]);

            if (! \Hash::check($request->bulk_password, auth()->user()->password)) {
                return response()->json([
                    'errors' => [
                        'bulk_password' => ['Incorrect password. Bulk process aborted.'],
                    ],
                ], 422);
            }

            return response()->json(['ok' => true]);
        }

        // ✅ Validate actual bulk submission
        $request->validate([
            'selected_students' => 'required|array',
            'selected_students.*' => 'exists:students,id',
            'bulk_password' => 'required|string',
        ]);

        if (! \Hash::check($request->bulk_password, auth()->user()->password)) {
            return back()->withErrors(['bulk_password' => 'Incorrect password. Bulk process aborted.']);
        }

        $studentIds = $request->input('selected_students', []);

        foreach ($studentIds as $studentId) {
            // Mark all requirements as passed
            \App\Models\StudentRequirement::where('student_id', $studentId)
                ->update(['is_passed' => true]);

            // ✅ Re-check student status after updating requirements
            app(\App\Http\Controllers\RequirementController::class)
                ->updateStudentPassedStatus($studentId);
        }

        Log::alert('Bulk pass success', ['students' => $studentIds]);

        return redirect()->back()->with('success', "Selected students' requirements have been marked as passed.");
    }

    public function getSectionsByCluster(Request $request, $clusterId)
    {
        $sections = \App\Models\Section::where('cluster_id', $clusterId)->get(['id', 'name']);

        return response()->json($sections);
    }

    public function exportPdf(Student $student)
    {
        // Load all necessary relationships
        $student->load([
            'user',
            'parents',
            'currentEnrollment.track',
            'currentEnrollment.cluster',
            'enrollments.track',
            'enrollments.cluster'
        ]);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.studentcrud.pdf', compact('student'));

        $filename = 'Student_' . str_replace(' ', '_', $student->first_name . '_' . $student->last_name) . '_Profile.pdf';
        return $pdf->download($filename);
    }

    public function toggleIsPasseds(Student $student)
    {
        $student->is_passed = !$student->is_passed;
        $student->save();

        return redirect()->back();
    }

    public function archive(Student $student)
    {
        $student->is_graduated = 1;
        $student->save();

        return redirect()->back()->with('success', 'Student archived successfully.');
    }

    public function archived(Request $request)
    {
        $query = Student::with(['currentEnrollment.track', 'currentEnrollment.cluster', 'enrollments.track', 'enrollments.cluster'])
                        ->where('is_graduated', 1);

        // Search filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('LRN', 'like', "%$search%");
            });
        }

        // Year filter
        if ($year = $request->input('year')) {
            $query->whereYear('updated_at', $year);
        }

        // Track filter
        if ($track = $request->input('track')) {
            $query->whereHas('currentEnrollment.track', function ($q) use ($track) {
                $q->where('name', 'like', "%$track%");
            });
        }

        // Sorting
        $sort = $request->input('sort', 'updated_at');
        $direction = $request->input('direction', 'desc');
        
        if (in_array($sort, ['LRN', 'first_name', 'last_name', 'updated_at'])) {
            $query->orderBy($sort, $direction);
        } else {
            $query->orderBy('updated_at', 'desc');
        }

        $students = $query->paginate(10)->withQueryString();

        return view('admin.graduatestudent', compact('students'));
    }

    public function restore(Student $student)
    {
        $student->is_graduated = 0;
        $student->save();

        return redirect()->route('admin.students.archived')->with('success', 'Student restored successfully.');
    }

    public function permanentDelete(Student $student)
    {
        Log::warning('Attempting to permanently delete student', [
            'student_id' => $student->id,
            'user_id' => $student->user_id,
            'deleted_by' => auth()->id(),
        ]);

        try {
            // Delete related records first
            $student->enrollments()->delete();
            $student->sectionAssignments()->delete();
            $student->subjectAssignments()->delete();
            $student->requirements()->delete();
            $student->parents()->delete();
            $student->awards()->delete();

            // Delete the user account if exists
            if ($student->user) {
                $student->user->forceDelete();
            }

            // Permanently delete the student
            $student->forceDelete();

            Log::info('Student permanently deleted successfully', [
                'student_id' => $student->id,
                'deleted_by' => auth()->id(),
            ]);

            return redirect()->route('admin.students.archived')
                ->with('success', 'Student permanently deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Error permanently deleting student', [
                'student_id' => $student->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('admin.students.archived')
                ->with('error', 'Failed to permanently delete student. Please try again.');
        }
    }

    public function graduatedProfile($id)
    {
        $student = Student::with([
            'currentEnrollment.track',
            'currentEnrollment.cluster',
            'enrollments.track',
            'enrollments.cluster',
            'user',
            'parents'
        ])->where('is_graduated', 1)->findOrFail($id);

        return view('admin.graduated-profile', compact('student'));
    }

    public function fixEnrollment(Request $request, Student $student)
    {
        $request->validate([
            'track_id' => 'required|exists:track,id',
            'cluster_id' => 'required|exists:cluster,id',
        ]);

        $currentEnrollment = $student->enrollments()
            ->where('academic_year_id', \App\Models\AcademicYear::getCurrentAcademicYear()?->id)
            ->first();

        if ($currentEnrollment) {
            $currentEnrollment->update([
                'track_id' => $request->track_id,
                'cluster_id' => $request->cluster_id,
            ]);
        }

        return redirect()->back()->with('success', 'Track and cluster updated successfully!');
    }
}
