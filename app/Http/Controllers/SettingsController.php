<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::firstOrCreate(['id' => 1], [
            'room_count' => 0,
            'section_naming_template' => 'Grade {grade} - Cluster {cluster} - Sec {number}',
            'q1_start' => null,
            'q1_end' => null,
            'q2_start' => null,
            'q2_end' => null,
            'q3_start' => null,
            'q3_end' => null,
            'q4_start' => null,
            'q4_end' => null,
            'admission_start' => null,
            'admission_end' => null,
        ]);

        // ✅ load the current academic year
        $academicYear = \App\Models\AcademicYear::getCurrentAcademicYear();

        return view('admin.settings.schoolsettings', compact('settings', 'academicYear'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'room_count' => 'required|integer|min:0',
            'section_naming_template' => 'required|string|max:255',
            // 'password' => 'required|string',

            // Quarters - basic valid dates
            'q1_start' => 'nullable|date',
            'q1_end' => 'nullable|date|after_or_equal:q1_start',
            'q2_start' => 'nullable|date',
            'q2_end' => 'nullable|date|after_or_equal:q2_start',
            'q3_start' => 'nullable|date',
            'q3_end' => 'nullable|date|after_or_equal:q3_start',
            'q4_start' => 'nullable|date',
            'q4_end' => 'nullable|date|after_or_equal:q4_start',

            // Admission Timeline
            'admission_start' => 'nullable|date',
            'admission_end' => 'nullable|date|after_or_equal:admission_start',
        ]);

        // Password check
        // if (!Hash::check($request->password, Auth::user()->password)) {
        //     return back()->withErrors(['password' => 'Incorrect password.']);
        // }

        // ✅ Load current academic year
        $ay = AcademicYear::getCurrentAcademicYear();

        if (!$ay) {
            return back()->withErrors([
                'academic_year' => 'No active academic year found. Please configure semesters first.'
            ]);
        }

        // ✅ Additional semantic validation: quarters must fall inside semesters
        if ($request->q1_start && $request->q1_end) {
            if ($request->q1_start < $ay->sem1_start_date || $request->q1_end > $ay->sem1_end_date) {
                return back()->withErrors([
                    'q1_start' => 'Quarter 1 must be within Semester 1 (' . $ay->sem1_start_date . ' to ' . $ay->sem1_end_date . ')'
                ]);
            }
        }

        if ($request->q2_start && $request->q2_end) {
            if ($request->q2_start < $ay->sem1_start_date || $request->q2_end > $ay->sem1_end_date) {
                return back()->withErrors([
                    'q2_start' => 'Quarter 2 must be within Semester 1 (' . $ay->sem1_start_date . ' to ' . $ay->sem1_end_date . ')'
                ]);
            }
        }

        if ($request->q3_start && $request->q3_end) {
            if ($request->q3_start < $ay->sem2_start_date || $request->q3_end > $ay->sem2_end_date) {
                return back()->withErrors([
                    'q3_start' => 'Quarter 3 must be within Semester 2 (' . $ay->sem2_start_date . ' to ' . $ay->sem2_end_date . ')'
                ]);
            }
        }

        if ($request->q4_start && $request->q4_end) {
            if ($request->q4_start < $ay->sem2_start_date || $request->q4_end > $ay->sem2_end_date) {
                return back()->withErrors([
                    'q4_start' => 'Quarter 4 must be within Semester 2 (' . $ay->sem2_start_date . ' to ' . $ay->sem2_end_date . ')'
                ]);
            }
        }

        // ✅ Save settings safely
        $setting = Setting::firstOrCreate(['id' => 1]);
        $setting->update([
            'room_count' => $request->room_count,
            'section_naming_template' => $request->section_naming_template,
            'q1_start' => $request->q1_start,
            'q1_end' => $request->q1_end,
            'q2_start' => $request->q2_start,
            'q2_end' => $request->q2_end,
            'q3_start' => $request->q3_start,
            'q3_end' => $request->q3_end,
            'q4_start' => $request->q4_start,
            'q4_end' => $request->q4_end,
            'admission_start' => $request->admission_start,
            'admission_end' => $request->admission_end,
        ]);

        return back()->with('success', 'Settings updated successfully.');
    }
}