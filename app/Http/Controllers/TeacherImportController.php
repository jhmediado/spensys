<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\TeacherImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FailedTeachersExport;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log; // <-- Add log facade

class TeacherImportController extends Controller
{
    public function showImportForm()
    {
       
        return view('admin.teachercrud.import'); // Make sure this Blade file exists
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv',
        ]);

        Log::info('Teacher import upload started', [
            'user_id' => optional($request->user())->id,
            'filename' => $request->file('file')->getClientOriginalName(),
        ]);

        $import = new TeacherImport;
        try {
            Excel::import($import, $request->file('file'));
        } catch (\Throwable $e) {
            Log::error('Critical error during teacher Excel import', [
                'exception' => $e->getMessage(),
                'user_id' => optional($request->user())->id,
            ]);
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }

        $successCount = $import->successCount ?? 0;
        $failedCount = count($import->failedRows ?? []);

        $responseData = [
            'message' => $failedCount > 0
                ? 'Teachers imported with some errors.'
                : 'Teachers imported successfully!',
            'success_count' => $successCount,
            'failed_count' => $failedCount,
        ];

        if ($failedCount > 0) {
            $folder = 'failed-rows';
            Storage::disk('public')->makeDirectory($folder);
            $filename = 'failed_teachers_' . now()->format('Ymd_His') . '_' . Str::random(6) . '.xlsx';
            $path = $folder . '/' . $filename;
            Excel::store(new FailedTeachersExport($import->failedRows), $path, 'public');
            $responseData['error_file'] = asset('storage/' . $path);

            Log::info('Failed teacher rows exported after import', [
                'user_id' => optional($request->user())->id,
                'failed_count' => $failedCount,
                'error_file' => $path,
            ]);
        }

        Log::info('Teacher import upload ended', [
            'user_id' => optional($request->user())->id,
            'success_count' => $successCount,
            'failed_count' => $failedCount,
        ]);

        if ($request->ajax()) {
            return response()->json($responseData);
        }

        // fallback for non-AJAX, redirect back with session flash messages
        if ($failedCount > 0) {
            return back()->with([
                'success' => $responseData['message'],
                'error_file' => $responseData['error_file'],
            ]);
        }

        return back()->with('success', $responseData['message']);
    }
}
