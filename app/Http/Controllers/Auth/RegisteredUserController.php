<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Cluster;
use App\Models\Setting;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Track;
use App\Models\User; // ✅ add this
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration form.
     */
    public function create()
    {
        $settings = Setting::first();
        $now = now();

        $admissionOpen = $settings &&
            $settings->admission_start &&
            $settings->admission_end &&
            $now->between($settings->admission_start, $settings->admission_end);

        $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
        $electives = \App\Models\Elective::where('is_active', 1)->get();
        
        return view('auth.register', [
            'tracks' => Track::all(),
            'clusters' => Cluster::all(),
            'electives' => $electives,
            'admissionOpen' => $admissionOpen,
        ]);
    }

    /**
     * Handle registration (with admission logic).
     */
    public function store(Request $request): RedirectResponse
    {
        // ✅ Check if admission is open first
        $settings = Setting::first();
        $now = Carbon::now();

        if (
            ! $settings || ! $settings->admission_start || ! $settings->admission_end ||
            $now->lt($settings->admission_start) || $now->gt($settings->admission_end)
        ) {
            return back()->withErrors(['admission_closed' => 'Admission period is currently closed.'])->withInput();
        }

        // ✅ Validate all fields including uniqueness checks
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'lrn' => ['required', 'digits:12', 'unique:students,LRN'],
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'sex' => 'required|in:Male,Female',
            'date_of_birth' => 'required|date',
            'age' => 'required|integer|min:10|max:25',
            'grade_level' => ['required', 'in:11,12'],
            'track' => 'required|integer|exists:track,id',
            'cluster' => 'required|integer|exists:cluster,id',
        ], [
            'email.unique' => 'This email is already registered. Please use a different email or login to your existing account.',
            'lrn.unique' => 'This LRN is already registered in the system. Please check your LRN or contact the administrator.',
        ]);



        DB::beginTransaction();
        try {
            // ✅ Create user first
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => 3, // student
                'email_verified_at' => null, // Ensure user needs verification
            ]);

            $user->assignRole('student');

            // ✅ Get track + cluster + academic year
            $track = Track::findOrFail($request->track);
            $cluster = Cluster::findOrFail($request->cluster);
            $academicYear = AcademicYear::getCurrentAcademicYear();

            if (!$academicYear) {
                throw new \Exception('No active academic year found.');
            }

            Log::info('🔹 Creating student record', ['req_grade_level' => $request->grade_level]);
            // ✅ Create linked student record (Personal info)
            $student = Student::create([
                'user_id' => $user->id,
                'LRN' => $request->lrn,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'suffix' => $request->suffix,
                'date_of_birth' => $request->date_of_birth,
                'age' => $request->age,
                'sex' => $request->sex,
                'current_grade_level' => $request->grade_level,
                'is_passed' => null, // Set as pending enrollment request
            ]);
            Log::info('✅ Student record created', ['crurrent_grade_level' => $student->current_grade_level]);

            // ✅ Create enrollment record with track and cluster
            if ($academicYear) {
                $enrollmentData = [
                    'student_id' => $student->id,
                    'academic_year_id' => $academicYear->id,
                    'grade_level' => $request->grade_level,
                    'track_id' => $track->id,
                    'cluster_id' => $cluster->id,
                    'enrollment_number' => null,
                    'learner_status' => 'pending',
                    'is_enrolled' => false,
                    'rank' => null,
                ];
                
                Log::info('Creating enrollment record', $enrollmentData);
                
                $enrollment = StudentEnrollment::create($enrollmentData);
                
                Log::info('Enrollment created', ['enrollment_id' => $enrollment->id, 'track_id' => $enrollment->track_id, 'cluster_id' => $enrollment->cluster_id]);
            }

            DB::commit();

            // Redirect to login with success message instead of auto-login
            return redirect()->route('login')->with('success', 'Enrollment successful! Your application has been submitted and is waiting for admin approval and verification. You will receive an email notification once approved.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Admission Registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()
                ->withErrors(['error' => 'Error: ' . $e->getMessage()])
                ->withInput();
        }
    }
}
