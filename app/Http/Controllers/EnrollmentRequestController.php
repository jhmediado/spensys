<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\BrevoMailer;


class EnrollmentRequestController extends Controller
{

    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $tracks = \App\Models\Track::all();
        $clusters = \App\Models\Cluster::all();
        
        // Calculate status counts from database
        $totalRequests = Student::whereNotNull('user_id')->count();
        $pendingCount = Student::whereNotNull('user_id')
            ->whereNull('is_passed')
            ->whereDoesntHave('enrollments', function($q) {
                $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                if ($currentYear) {
                    $q->where('academic_year_id', $currentYear->id);
                }
            })
            ->count();
        $approvedCount = Student::whereNotNull('user_id')
            ->where('is_passed', 1)
            ->whereDoesntHave('enrollments', function($q) {
                $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                if ($currentYear) {
                    $q->where('academic_year_id', $currentYear->id);
                }
            })->count();

        $rejectedCount = Student::whereNotNull('user_id')
            ->where('is_passed', 0)
            ->whereDoesntHave('enrollments', function ($q) {
                $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                if ($currentYear) {
                    $q->where('academic_year_id', $currentYear->id)
                    ->where('is_enrolled', true);
                }
            })
            ->count();

        $enrolledCount = Student::whereNotNull('user_id')
            ->whereHas('enrollments', function($q) {
                $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                if ($currentYear) {
                    $q->where('academic_year_id', $currentYear->id);
                }
            })->count();
        $unsubmittedCount = 0;

        // Subqueries
        $passedRequirements = DB::raw('
            (SELECT COUNT(*) 
            FROM student_requirements sr 
            WHERE sr.student_id = students.id 
            AND sr.is_passed = 1
            ) as passed_requirements_count
        ');

        $totalRequirements = DB::raw('
            (SELECT COUNT(*) 
            FROM student_requirements sr 
            WHERE sr.student_id = students.id
            ) as total_requirements_count
        ');

        $lastSubmission = DB::raw('
            (SELECT FROM_UNIXTIME(MAX(GREATEST(
                UNIX_TIMESTAMP(sr.created_at), 
                UNIX_TIMESTAMP(sr.updated_at)
            ))) 
            FROM student_requirements sr 
            WHERE sr.student_id = students.id
            ) as last_submission_at
        ');

        // Show only pending enrollment requests (not yet enrolled)
        $query = Student::with([
            'requirements',
            'section',
            'track',
            'cluster',
            'user',
            'enrollments'
        ])
        ->addSelect([
            'students.*',
            $passedRequirements,
            $totalRequirements,
            $lastSubmission,
        ])
        ->whereNotNull('user_id')
        ->whereHas('user')
        ->whereNull('students.is_passed') // ✅ ONLY PENDING
        ->whereDoesntHave('enrollments', function($q) {
            $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
            if ($currentYear) {
                $q->where('academic_year_id', $currentYear->id)
                ->where('is_enrolled', true);
            }
        });

        // Hide students already assigned to sections
        // ->whereDoesntHave('section');

        /* ───────────────────────────────
        * 🔍 SEARCH
        * ─────────────────────────────── */
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                ->orWhere('last_name', 'like', "%$search%")
                ->orWhere('LRN', 'like', "%$search%");
            });
        }

        /* ───────────────────────────────
        * 🔎 FILTERS
        * ─────────────────────────────── */
        if ($track = $request->input('track_id')) {
            $query->where('track_id', $track);
        }

        if ($cluster = $request->input('cluster_id')) {
            $query->where('cluster_id', $cluster);
        }

        if ($gender = $request->input('gender')) {
            if (in_array($gender, ['Male', 'Female'])) {
                $query->where('sex', $gender);
            }
        }

        /* ───────────────────────────────
        * 🟡 STATUS FILTER
        * ─────────────────────────────── */
        if ($status = $request->input('status')) {
            if ($status === 'pending') {
                $query->where(function($q) {
                    $q->whereNull('students.is_passed');
                });
            }
            elseif ($status === 'approved') {
                $query->where('students.is_passed', 1)
                      ->whereDoesntHave('enrollments', function($q) {
                          $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                          if ($currentYear) {
                              $q->where('academic_year_id', $currentYear->id);
                          }
                      });
            }
            elseif ($status === 'rejected') {
                return redirect()->route('admin.rejected.index');
            }
            elseif ($status === 'enrolled') {
                $query->whereHas('enrollments', function($q) {
                    $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                    if ($currentYear) {
                        $q->where('academic_year_id', $currentYear->id);
                    }
                });
            }
            elseif ($status === 'unsubmitted') {
                $query->where(function($q) {
                    $q->whereNull('students.is_passed');
                })
                ->whereRaw('(SELECT COUNT(*) FROM student_requirements sr WHERE sr.student_id = students.id) = 0');
            }
        }

        /* ───────────────────────────────
        * 📌 ORDERING
        * ─────────────────────────────── */
        $query->orderByRaw('
            CASE
                WHEN students.is_passed = 1 THEN 3
                WHEN (SELECT COUNT(*) FROM student_requirements sr WHERE sr.student_id = students.id) > 0
                    AND (SELECT COUNT(*) FROM student_requirements sr WHERE sr.student_id = students.id AND sr.is_passed = 1) 
                        < (SELECT COUNT(*) FROM student_requirements sr WHERE sr.student_id = students.id)
                THEN 1
                WHEN (SELECT COUNT(*) FROM student_requirements sr WHERE sr.student_id = students.id) = 0
                THEN 2
                ELSE 4
            END ASC
        ')->orderBy('created_at', 'desc');

        $students = $query->paginate($perPage)->withQueryString();
        
        return view('admin.enrollment', compact('students', 'tracks', 'clusters', 'perPage', 'totalRequests', 'pendingCount', 'approvedCount', 'enrolledCount','rejectedCount', 'unsubmittedCount'));
    }

    public function bulkPassRequirements(Request $request)
    {
        $studentIds = $request->input('student_ids', []);

        if (empty($studentIds)) {
            Log::warning('⚠️ bulkPassRequirements called with no student IDs.', [
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
            ]);
            return back()->with('error', 'No students selected.');
        }

        Log::info('🟢 Starting bulkPassRequirements operation.', [
            'user_id' => auth()->id(),
            'student_ids' => $studentIds,
            'ip' => $request->ip(),
        ]);

        try {
            $students = \App\Models\Student::whereIn('id', $studentIds)->get();
            
            $updated = \App\Models\Student::whereIn('id', $studentIds)
                ->update(['is_passed' => 1, 'updated_at' => now()]);

            // Send email notifications
            foreach ($students as $student) {
                \Mail::to($student->user->email)->send(new \App\Mail\EnrollmentApproved($student));
            }

            Log::info('✅ bulkPassRequirements completed successfully.', [
                'user_id' => auth()->id(),
                'updated_rows' => $updated,
            ]);

            return back()->with('success', "$updated students marked as passed and notified via email.");
        } catch (\Exception $e) {
            Log::error('❌ bulkPassRequirements failed.', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
                'student_ids' => $studentIds,
            ]);

            return back()->with('error', 'Failed to update students. Check logs for details.');
        }
    }

    public function showProfile($id)
    {
        $student = Student::with([
            'requirements',
            'track',
            'cluster', 
            'currentEnrollment.track',
            'currentEnrollment.cluster',
            'user',
            'parents'
        ])->findOrFail($id);

        return view('admin.enrollment-profile', compact('student'));
    }

    public function destroyEnrollment($id)
{
    $student = Student::findOrFail($id);
    $student->delete();

    return redirect()->back()->with('success', 'Student deleted successfully.');
}

    public function history(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        
        $query = Student::with(['user', 'track', 'cluster', 'enrollments'])
            ->whereNotNull('user_id')
            ->where(function($q) {
                $q->where('is_passed', 1)
                  ->orWhere('is_passed', 0)
                  ->orWhereHas('enrollments', function($subQ) {
                      $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                      if ($currentYear) {
                          $subQ->where('academic_year_id', $currentYear->id);
                      }
                  });
            });

        // Date filter
        if ($request->filled('date_from')) {
            $query->whereDate('updated_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('updated_at', '<=', $request->date_to);
        }

        // Status filter
        if ($request->filled('status')) {
            if ($request->status === 'approved') {
                $query->where('is_passed', 1)->whereDoesntHave('enrollments');
            } elseif ($request->status === 'rejected') {
                $query->where('is_passed', 0);
            } elseif ($request->status === 'enrolled') {
                $query->whereHas('enrollments', function($q) {
                    $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
                    if ($currentYear) {
                        $q->where('academic_year_id', $currentYear->id);
                    }
                });
            }
        }

        $students = $query->orderBy('updated_at', 'desc')->paginate($perPage)->withQueryString();
        
        return view('admin.enrollment-history', compact('students', 'perPage'));
    }

    public function approve($id)
    {
        Log::info('🔥 APPROVE METHOD CALLED', [
            'student_id' => $id,
            'user_id' => auth()->id(),
            'request_method' => request()->method(),
            'request_url' => request()->url(),
        ]);
        
        try {
            $student = Student::findOrFail($id);
            
            Log::info('📝 Student found, updating status', [
                'student_id' => $id,
                'current_is_passed' => $student->is_passed,
            ]);
            
            $student->update(['is_passed' => 1]);
            
            Log::info('✅ Student status updated', [
                'student_id' => $id,
                'new_is_passed' => $student->fresh()->is_passed,
            ]);
            
            // Auto-enroll the student
            $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
            if ($currentYear) {
                $existingEnrollment = \App\Models\StudentEnrollment::where('student_id', $student->id)
                    ->where('academic_year_id', $currentYear->id)
                    ->first();
                    
                if (!$existingEnrollment) {
                    // Get track and cluster from any existing enrollment or student record
                    $anyEnrollment = \App\Models\StudentEnrollment::where('student_id', $student->id)->first();
                    $trackId = $anyEnrollment?->track_id ?? $student->track_id ?? 1; // Default to track 1 if none
                    $clusterId = $anyEnrollment?->cluster_id ?? $student->cluster_id ?? 1; // Default to cluster 1 if none
                    
                    $enrollment = \App\Models\StudentEnrollment::create([
                        'student_id' => $student->id,
                        'academic_year_id' => $currentYear->id,
                        'grade_level' => $student->current_grade_level ?? 11,
                        'track_id' => $trackId,
                        'cluster_id' => $clusterId,
                        'enrollment_number' => $this->generateEnrollmentNumber(),
                        'learner_status' => $student->learners_status ?? 'New',
                        'is_enrolled' => true,
                    ]);
                    
                    Log::info('✅ New enrollment created', [
                        'enrollment_id' => $enrollment->id,
                        'enrollment_number' => $enrollment->enrollment_number,
                        'track_id' => $trackId,
                        'cluster_id' => $clusterId,
                    ]);
                } else {
                    // Update existing enrollment to enrolled status
                    $existingEnrollment->update(['is_enrolled' => true]);
                    
                    Log::info('✅ Existing enrollment updated', [
                        'enrollment_id' => $existingEnrollment->id,
                        'enrollment_number' => $existingEnrollment->enrollment_number,
                    ]);
                }
            }
            
            // Send email notification
            try {
                \Mail::to($student->user->email)->send(new \App\Mail\EnrollmentApproved($student));
                Log::info('📧 Email sent successfully');
            } catch (\Exception $mailError) {
                Log::warning('📧 Email failed but continuing', ['error' => $mailError->getMessage()]);
            }
            
            Log::info('✅ Student enrollment approved and enrolled.', [
                'student_id' => $id,
                'user_id' => auth()->id(),
            ]);
            
            return back()->with('success', 'Student approved and enrolled successfully.');
        } catch (\Exception $e) {
            Log::error('❌ Failed to approve enrollment.', [
                'error' => $e->getMessage(),
                'student_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to approve enrollment.');
        }
    }

    public function reject($id)
    {
        $student = Student::with('user')->findOrFail($id);

        if ($student->is_passed === 0) {
            return back()->with('error', 'Student is already rejected.');
        }

        // 1️⃣ Reject student
        $student->update(['is_passed' => 0]);

        // 2️⃣ Send rejection email via Brevo API
        try {
            if ($student->user && $student->user->email) {
                $brevoMailer = new BrevoMailer();

                $brevoMailer->send(
                    $student->user->email,
                    'Enrollment Application Update - Nabua National High School',
                    view('emails.enrollment-rejected', [
                        'student' => $student,
                    ])->render()
                );

                Log::info('📧 Brevo rejection email sent successfully', [
                    'student_id' => $student->id,
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('📧 Rejection email failed but rejection succeeded', [
                'student_id' => $student->id,
                'error' => $e->getMessage(),
            ]);
        }

        return back()->with('success', 'Student enrollment rejected successfully.');
    }

    public function enroll($id)
    {
        try {
            $student = Student::with(['track', 'cluster'])->findOrFail($id);
            
            Log::info('🎯 Starting enrollment process', [
                'student_id' => $id,
                'student_name' => $student->first_name . ' ' . $student->last_name,
                'is_passed' => $student->is_passed,
            ]);
            
            // Check if student is approved
            if (!$student->is_passed) {
                return back()->with('error', 'Student must be approved before enrollment.');
            }
            
            // Check if already enrolled
            $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
            if (!$currentYear) {
                return back()->with('error', 'No active academic year found.');
            }
            
            $existingEnrollment = \App\Models\StudentEnrollment::where('student_id', $student->id)
                ->where('academic_year_id', $currentYear->id)
                ->first();
                
            if ($existingEnrollment) {
                return back()->with('error', 'Student is already enrolled for this academic year.');
            }
            
            // Create enrollment record
            $enrollment = \App\Models\StudentEnrollment::create([
                'student_id' => $student->id,
                'academic_year_id' => $currentYear->id,
                'grade_level' => $student->current_grade_level ?? 11,
                'track_id' => $student->track_id,
                'cluster_id' => $student->cluster_id,
                'enrollment_number' => $this->generateEnrollmentNumber(),
                'learner_status' => $student->learners_status ?? 'New',
                'is_enrolled' => 1,
            ]);
            
            Log::info('✅ Student enrolled successfully.', [
                'student_id' => $id,
                'enrollment_id' => $enrollment->id,
                'enrollment_number' => $enrollment->enrollment_number,
            ]);
            
            return back()->with('success', "Student {$student->first_name} {$student->last_name} enrolled successfully! Enrollment #: {$enrollment->enrollment_number}");
        } catch (\Exception $e) {
            Log::error('❌ Failed to enroll student.', [
                'error' => $e->getMessage(),
                'student_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->with('error', 'Failed to enroll student: ' . $e->getMessage());
        }
    }

    private function generateEnrollmentNumber()
    {
        $year = date('Y');
        $lastEnrollment = \App\Models\StudentEnrollment::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();
        
        $nextNumber = $lastEnrollment ? (int)substr($lastEnrollment->enrollment_number, -4) + 1 : 1;
        
        return $year . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

}