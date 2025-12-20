<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Student;

class StudentDashboardController extends Controller
{
    public function index()
    {
        // Get the logged-in user
        $user = Auth::user();

        // Try to get the related student profile
        $student = $user->student ?? Student::where('user_id', $user->id)->first();

        // Return the dashboard view
        return view('student.dashboard', compact('student'));
    }
}
