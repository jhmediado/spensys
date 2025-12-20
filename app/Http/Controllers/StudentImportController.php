<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\StudentImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FailedStudentsExport;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\HeadingRowImport;
// use Illuminate\Support\Facades\Mail; // Uncomment when using real email
// use App\Mail\WelcomeStudentMail; // Uncomment when using real email
class StudentImportController extends Controller
{
    public function showImportForm(Request $request)
    {
        // Determine context for view logic (admin or registrar)
        $isAdmin = $request->routeIs('admin.*');
        $routePrefix = $isAdmin ? 'admin.students.' : 'registrar.students.';

        // Pass $routePrefix so your form can use it for action URL etc
        return view('studentcrud.import', compact('routePrefix', 'isAdmin'));
        // (Assuming view is resources/views/studentcrud/import.blade.php)
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv',
        ]);

        $requiredHeaders = [
            'enrollment_number',
            'lrn',
            'first_name',
            'middle_name',
            'last_name',
            'suffix',
            'email',
            'grade_level',
            'cluster',
        ];

        $headingRows = Excel::toArray(new HeadingRowImport, $request->file('file'));
        $fileHeaders = isset($headingRows[0][0]) ? $headingRows[0][0] : [];

        $fileHeadersLower = array_map('strtolower', array_map('trim', $fileHeaders));
        $missingHeaders = [];
        foreach ($requiredHeaders as $header) {
            if (!in_array(strtolower($header), $fileHeadersLower)) {
                $missingHeaders[] = $header;
            }
        }

        if (count($missingHeaders) > 0) {
            $msg = 'Import failed. The following required header(s) are missing or misspelled: ' . implode(', ', $missingHeaders);
            if ($request->ajax()) {
                return response()->json(['error' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        Log::info('Student import upload started', [
            'user_id' => optional($request->user())->id,
            'filename' => $request->file('file')->getClientOriginalName(),
        ]);

        $import = new StudentImport;

        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            Log::error('Critical error during student Excel import', [
                'exception' => $e->getMessage(),
                'user_id' => optional($request->user())->id,
            ]);
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }

        $successCount = $import->successCount ?? 0;
        $failedCount = count($import->failedRows ?? []);

        // $successfulEmails = $import->getSuccessfulEmails();
        // foreach ($successfulEmails as $email) {
        //     Log::info("Would send welcome email to: {$email}");
        // }

        $responseData = [
            'message' => $failedCount > 0
                ? 'Students imported with some errors.'
                : 'Students imported successfully!',
            'success_count' => $successCount,
            'failed_count' => $failedCount,
        ];

        if ($failedCount > 0) {
            $folder = 'failed-rows';
            Storage::disk('public')->makeDirectory($folder);
            $filename = 'failed_students_' . now()->format('Ymd_His') . '_' . Str::random(6) . '.xlsx';
            $path = $folder . '/' . $filename;
            Excel::store(new FailedStudentsExport($import->failedRows), $path, 'public');
            $responseData['error_file'] = asset('storage/' . $path);

            Log::info('Failed student rows exported after import', [
                'user_id' => optional($request->user())->id,
                'failed_count' => $failedCount,
                'error_file' => $path,
            ]);
        }

        Log::info('Student import upload ended', [
            'user_id' => optional($request->user())->id,
            'success_count' => $successCount,
            'failed_count' => $failedCount,
        ]);

        if ($request->ajax()) {
            return response()->json($responseData);
        }

        // (optional) Can also redirect back to the right index/list depending on role
        if ($failedCount > 0) {
            return back()->with([
                'success'    => $responseData['message'],
                'error_file' => $responseData['error_file'],
            ]);
        }
        return back()->with('success', $responseData['message']);
    }

   
}
