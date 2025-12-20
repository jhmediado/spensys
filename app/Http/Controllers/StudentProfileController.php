<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\AcademicYear;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // Add this import for PDF generation
use Illuminate\Support\Facades\Storage;

class StudentProfileController extends Controller
{
    public function edit()
    {
        $student = Student::with(['parents', 'user', 'currentEnrollment.track', 'currentEnrollment.cluster', 'requirements', 'currentSectionAssignment.section'])
            ->where('user_id', Auth::id())
            ->first();

        // Create student record if it doesn't exist
        if (!$student) {
            $user = Auth::user();
            
            // Generate unique LRN
            do {
                $lrn = str_pad(mt_rand(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            } while (Student::where('LRN', $lrn)->exists());
            
            $student = Student::create([
                'user_id' => Auth::id(),
                'first_name' => $user->name ?? 'Student',
                'last_name' => 'User',
                'LRN' => $lrn
            ]);
            $student->load(['parents', 'user', 'currentEnrollment.track', 'currentEnrollment.cluster']);
        }

        if (! $student->parents) {
            $student->parents()->create([]);
            $student->load('parents');
        }

        $currentEnrollment = $student->currentEnrollment;

        return view('student.profiling', compact('student', 'currentEnrollment'));
    }

    public function update(Request $request)
    {
        $student = Student::with('parents', 'user')
            ->where('user_id', Auth::id())
            ->first();

        // Create student record if it doesn't exist
        if (!$student) {
            $user = Auth::user();
            
            // Generate unique LRN
            do {
                $lrn = str_pad(mt_rand(100000000000, 999999999999), 12, '0', STR_PAD_LEFT);
            } while (Student::where('LRN', $lrn)->exists());
            
            $student = Student::create([
                'user_id' => Auth::id(),
                'first_name' => $user->name ?? 'Student',
                'last_name' => 'User',
                'LRN' => $lrn
            ]);
            $student->load(['parents', 'user']);
        }

        /**
         * STEP 1: Decide requirement types dynamically
         */
        $requirementTypes = [];

        if ($student->grade_level == '12' && strtolower($student->learners_status) == 'transferee') {
            $requirementTypes = [
                'sf9',                // Report Card
                'birthcertificate',   // Birth Certificate
                'photo',               // 2 pcs Photo (Handled as single softcopy file here)
            ];
        } else {
            $requirementTypes = [
                'sf9',
                'birthcertificate',
                'completion_certificate',
                'photo',
            ];
        }

        /**
         * STEP 2: Build dynamic validation rules
         */
        $dynamicFileRules = [];
        foreach ($requirementTypes as $type) {
            if ($type === 'photo') {
                $dynamicFileRules[$type] = 'nullable|file|mimes:jpg,jpeg,png|max:2048';
            } else {
                $dynamicFileRules[$type] = 'nullable|file|mimes:pdf|max:2048';
            }
        }

        $validated = $request->validate(array_merge([
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'enrollment_number' => 'nullable|string|max:255',
            'is_disabled' => 'nullable|boolean',
            'is_4ps' => 'nullable|boolean',
            'is_passed' => 'nullable|boolean',
            'first_name' => 'nullable|string',
            'middle_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'suffix' => 'nullable|string|in:Jr.,Sr.,II,III,IV,Other',
            'LRN' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'place_of_birth' => 'nullable|string',
            'sex' => 'nullable|in:Male,Female',
            'religion' => 'nullable|string',
            'contact_number' => 'nullable|regex:/^(09)[0-9]{9}$/',
            'is_indigenous' => 'nullable|boolean',
            'ip_ic' => 'nullable|string',
            'house_address' => 'nullable|string',
            'barangay' => 'nullable|string',
            'city' => 'nullable|string',
            'province' => 'nullable|string',
            'zipcode' => 'nullable|string',
            'is_same_address' => 'nullable|boolean',
            'track_id' => 'nullable|exists:track,id',
            'cluster_id' => 'nullable|exists:cluster,id',
            'learners_status' => 'nullable|string',
            'jhs_average' => 'nullable|numeric',
            'jhs_completion' => 'nullable|string',
            'jhs_school_name' => 'nullable|string',
            'jhs_type' => 'nullable|string',
            'jhs_address' => 'nullable|string',
            'jhs_last_school_year_attended' => 'nullable|string',
            'jhs_school_id' => 'nullable|string',

            // Parents
            'fa_full_name' => 'nullable|string|max:100|regex:/^[a-zA-Z\s.]+$/',
            'fa_contact_num' => 'nullable|regex:/^(09)[0-9]{9}$/',
            'fa_occupation' => 'nullable|string|max:60',

            'ma_maiden_name' => 'nullable|string|max:100|regex:/^[a-zA-Z\s.]+$/',
            'ma_contact_number' => 'nullable|regex:/^(09)[0-9]{9}$/',
            'ma_occupation' => 'nullable|string|max:60',

            'guardian' => 'nullable|string|max:100|regex:/^[a-zA-Z\s.]+$/',
            'relationship_w_guardian' => 'nullable|string|max:40',
            'guardian_contact_num' => 'nullable|regex:/^(09)[0-9]{9}$/',

        ], $dynamicFileRules));

        /**
         * STEP 3: Update student record (exclude track_id and cluster_id)
         */
        $studentData = array_diff_key($validated, array_flip(['track_id', 'cluster_id']));
        $student->update($studentData);

        /**
         * STEP 3.5: Update enrollment track/cluster if provided
         */
        if (isset($validated['track_id']) || isset($validated['cluster_id'])) {
            $currentEnrollment = $student->currentEnrollment;
            if ($currentEnrollment) {
                $enrollmentData = [];
                if (isset($validated['track_id'])) {
                    $enrollmentData['track_id'] = $validated['track_id'];
                }
                if (isset($validated['cluster_id'])) {
                    $enrollmentData['cluster_id'] = $validated['cluster_id'];
                }
                $currentEnrollment->update($enrollmentData);
            }
        }

        /**
         * STEP 4: Handle parent/guardian info
         */
        $parentFields = [
            'fa_full_name',
            'fa_contact_num',
            'fa_occupation',
            'ma_maiden_name',
            'ma_contact_number',
            'ma_occupation',
            'guardian',
            'relationship_w_guardian',
            'guardian_contact_num',
        ];

        $parentData = array_intersect_key($validated, array_flip($parentFields));
        $student->parents()->updateOrCreate([], $parentData);

        /**
         * STEP 5: Handle requirements upload dynamically
         */
        foreach ($requirementTypes as $type) {
            if ($request->hasFile($type)) {
                $file = $request->file($type);

                // make filename unique
                $filename = Str::uuid().'.'.$file->getClientOriginalExtension();
                $path = $file->storeAs(
                    'student-requirements/'.$student->id,
                    $filename,
                    'public' // ✅ force to store on the public disk
                );

                $requirement = $student->requirements()->firstOrNew([
                    'type' => $type,
                ]);

                $requirement->file_path = $path;
                $requirement->is_passed = false;
                $requirement->save();
            }
        }

        /**
         * STEP 6: Handle Profile Photo Upload (with cleanup)
         */
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Delete old profile photo if it exists
            if ($student->profile_photo_url && Storage::disk('public')->exists($student->profile_photo_url)) {
                Storage::disk('public')->delete($student->profile_photo_url);
            }

            // Store new file
            $path = $file->storeAs('student-profile-photos/' . $student->id, $filename, 'public');

            // Update student's record directly
            $student->update(['profile_photo_url' => $path]);
        }

        return redirect()->route('student.profiling.edit')
            ->with('success', 'Profile updated successfully!');
    }

    // New method: Generate and download PDF
    public function pdf()
    {
        $student = Student::with([
            'parents',
            'user',
            'currentEnrollment.track',
            'currentEnrollment.cluster',
            'currentSectionAssignment.section'
        ])->where('user_id', Auth::id())->first();
        
        if (!$student) {
            return redirect()->route('student.profiling.edit')->with('error', 'Student profile not found.');
        }
        
        $currentEnrollment = $student->currentEnrollment;
        
        // Load PDF view with student data
        $pdf = Pdf::loadView('student.pdf', compact('student', 'currentEnrollment'));
        
        // Download as PDF with filename
        $filename = 'Student_Profile_'.($student->LRN ?? 'ID_'.$student->id).'.pdf';

        return $pdf->stream($filename);
    }
}
