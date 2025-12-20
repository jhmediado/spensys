<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Student;


class AdminDashboarController extends Controller
{
    public function index()
    {
        $roomCount = Setting::first()->room_count ?? 0;

        // 📊 Core Counts
        $totalStudents = \App\Models\Student::count();
        $totalTeachers = \App\Models\Employee::whereHas('user', function ($q) {
            $q->where('role_id', 2);
        })->count();

        // Use StudentEnrollment table for more accurate enrollment status
        $currentAY = \App\Models\AcademicYear::getCurrentAcademicYear();

        if ($currentAY) {

            // ⏳ Pending = not approved/rejected AND not enrolled yet
            $pendingEnrollments = Student::whereNull('is_passed')
                ->whereDoesntHave('enrollments', function ($q) use ($currentAY) {
                    $q->where('academic_year_id', $currentAY->id);
                })
                ->count();

            // ✅ Approved = approved but NOT yet enrolled
            $approvedEnrollments = Student::where('is_passed', 1)
                ->whereDoesntHave('enrollments', function ($q) use ($currentAY) {
                    $q->where('academic_year_id', $currentAY->id);
                })
                ->count();

            // ❌ Rejected = rejected students (always countable)
            $rejectedEnrollments = Student::where('is_passed', 0)->count();

        } else {
            // Fallback (no academic year)
            $pendingEnrollments  = Student::whereNull('is_passed')->count();
            $approvedEnrollments = Student::where('is_passed', 1)->count();
            $rejectedEnrollments = Student::where('is_passed', 0)->count();
        }

        // 👩‍🦰 Sex distribution
        $sexCounts = \App\Models\Student::selectRaw('sex, COUNT(*) as count')
            ->groupBy('sex')
            ->pluck('count', 'sex')
            ->toArray();

        // 🧩 Cluster Analytics (fixed table + proper join)
        $clusterCounts = \App\Models\Cluster::select('cluster.name')
            ->leftJoin('student_enrollments', 'student_enrollments.cluster_id', '=', 'cluster.id')
            ->leftJoin('students', 'students.id', '=', 'student_enrollments.student_id')
            ->groupBy('cluster.id', 'cluster.name')
            ->orderBy('cluster.name')
            ->selectRaw('COUNT(students.id) as total_students')
            ->pluck('total_students', 'cluster.name')
            ->toArray();

        // 📊 Track Analytics
        $trackCounts = \App\Models\Track::select('track.name')
            ->leftJoin('student_enrollments', 'student_enrollments.track_id', '=', 'track.id')
            ->leftJoin('students', 'students.id', '=', 'student_enrollments.student_id')
            ->groupBy('track.id', 'track.name')
            ->orderBy('track.name')
            ->selectRaw('COUNT(students.id) as total_students')
            ->pluck('total_students', 'track.name')
            ->toArray();

        // 🔁 Return all data to the view
        return view('admin.dashboard', compact(
            'roomCount',
            'totalStudents',
            'totalTeachers',
            'pendingEnrollments',
            'approvedEnrollments',
            'rejectedEnrollments',
            'sexCounts',
            'clusterCounts',
            'trackCounts'
        ));
    }

    public function updateRoomCount(Request $request)
    {
        $request->validate([
            'room_count' => 'required|integer|min:0',
            'password' => 'required|string',
        ]);

        // Validate password
        if (!Hash::check($request->password, Auth::user()->password)) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        // Update settings (assuming only 1 row)
        $setting = Setting::firstOrCreate(['id' => 1]);
        $setting->room_count = $request->room_count;
        $setting->save();

        return back()->with('success', 'Room count updated successfully.');
    }
}
