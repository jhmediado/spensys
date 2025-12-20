<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Track;
use App\Models\Cluster;
use App\Models\Setting;
use App\Models\AcademicYear;
use App\Models\StudentEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AdmissionController extends Controller
{
    public function submit(Request $request)
    {
        Log::info('🔹 [AdmissionController@submit] Admission form submission started.', [
            'request_payload' => $request->except('enpassword')
        ]);

        // ✅ Check admission timeframe
        $settings = Setting::first();
        $now = Carbon::now();
        Log::info('🔹 Admission period check', [
            'current_time' => $now,
            'admission_start' => $settings?->admission_start,
            'admission_end' => $settings?->admission_end
        ]);

        if (
            !$settings || !$settings->admission_start || !$settings->admission_end ||
            $now->lt($settings->admission_start) || $now->gt($settings->admission_end)
        ) {
            Log::warning('⛔ Admission closed or invalid timeframe.');
            return redirect()->back()->withErrors([
                'admission_closed' => 'Admission period is currently closed. Please check back later.'
            ]);
        }

        // ✅ Validate fields
        try {
            $validated = $request->validate([
                'lrn' => 'required|string|max:50|unique:students,LRN',
            ], [
                'lrn.unique' => 'This LRN is already registered in the system. Please check the LRN and try again.',
                'first_name' => 'required|string|max:255',
                'middle_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'suffix' => 'nullable|string|max:10',
                'track' => 'required|integer|exists:track,id',
                'cluster' => 'required|integer|exists:cluster,id',
                'email' => 'required|email|unique:users,email',
                'enpassword' => 'required|string|min:6',
                'sex' => 'required|in:Male,Female',
                'grade_level' => ['required', 'in:11,12'],
                'date_of_birth' => 'nullable|date',
                'age' => 'nullable|integer|min:10|max:100',
            ]);
            Log::info('✅ Validation passed.', $validated);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('❌ Validation failed.', [
                'errors' => $e->errors(),
            ]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();
        try {
            Log::info('🔹 Transaction started.');

            // ✅ Get track and cluster
            $track = Track::find($request->track);
            if (!$track) {
                Log::error('❌ Track not found', ['track_id' => $request->track]);
                return redirect()->back()->withErrors(['track' => 'Selected track does not exist.'])->withInput();
            }
            Log::info('✅ Track found', ['track' => $track->toArray()]);

            // ✅ Get current academic year
            $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
            Log::info('🔹 Current Academic Year fetched', ['academic_year' => $currentAcademicYear]);

            // ✅ Validate cluster belongs to track & academic year
            $validClusters = $track->clusters()
                ->where('academic_year_id', $currentAcademicYear->id)
                ->pluck('id')
                ->toArray();

            Log::info('🔹 Valid clusters based on track + academic year', [
                'track_id' => $track->id,
                'academic_year_id' => $currentAcademicYear->id,
                'validClusters' => $validClusters
            ]);

            if (!in_array($request->cluster, $validClusters)) {
                Log::error('❌ Invalid cluster for chosen track or academic year', [
                    'chosen_cluster' => $request->cluster,
                    'valid_clusters' => $validClusters
                ]);
                return redirect()->back()->withErrors([
                    'cluster' => 'Selected cluster is invalid for the chosen track or current academic year.'
                ])->withInput();
            }

            $cluster = Cluster::find($request->cluster);
            if (!$cluster) {
                Log::error('❌ Cluster not found', ['cluster_id' => $request->cluster]);
                return redirect()->back()->withErrors(['cluster' => 'Selected cluster does not exist.'])->withInput();
            }
            Log::info('✅ Cluster found', ['cluster' => $cluster->toArray()]);

            // ✅ Create user
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->enpassword),
                'role_id' => 3, // assume role_id 3 = student
            ]);
            $user->assignRole('student');
            Log::info('✅ User created & role assigned', ['user' => $user->toArray()]);

            // ✅ Generate unique enrollment number
            do {
                $enrollment_number = 'ENR' . strtoupper(bin2hex(random_bytes(4)));
                $exists = StudentEnrollment::where('enrollment_number', $enrollment_number)->exists();
            } while ($exists);

            Log::debug('🔹 Generated enrollment number', ['enrollment' => $enrollment_number]);

            // ✅ Create Student
            $student = Student::create([
                'user_id' => $user->id,
                'LRN' => $request->lrn,
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'suffix' => $request->suffix,
                'sex' => $request->sex,
                'date_of_birth' => $request->date_of_birth,
                'age' => $request->age,
            ]);
            Log::info('✅ Student record created', ['student' => $student->toArray()]);

            // ✅ Create Student Enrollment record
            $enrollment = StudentEnrollment::create([
                'student_id'        => $student->id,
                'academic_year_id'  => $currentAcademicYear->id,
                'grade_level'       => $request->grade_level,
                'track_id'          => $track->id,
                'cluster_id'        => $cluster->id,
                'enrollment_number' => $enrollment_number,
                'learner_status'    => null,
                'rank'              => null,
            ]);
            Log::info('✅ Student Enrollment record created', ['enrollment' => $enrollment->toArray()]);

            DB::commit();
            Log::info('✅ Transaction committed. Admission successfully submitted.');
            return redirect()->back()->with('success', 'Admission submitted successfully! You can now log in.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Admission form ERROR rolled back transaction', [
                'exception_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->withErrors([
                'error' => 'There was a problem processing your request. Please try again.'
            ])->withInput();
        }
    }
}