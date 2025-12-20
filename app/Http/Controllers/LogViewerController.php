<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LogViewerController extends Controller
{
    public function index()
    {
        // show the password input form
        return view('logs.password');
    }

    public function verifyPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        // get the admin user (role_id = 1)
        $admin = User::where('role_id', 1)->first();

        if (!$admin) {
            return back()->withErrors(['password' => 'No admin user found.']);
        }

        // check password
        if (!Hash::check($request->password, $admin->password)) {
            return back()->withErrors(['password' => 'Incorrect password.']);
        }

        // password is correct, show logs
        $logPath = storage_path('logs/laravel.log');

        if (!File::exists($logPath)) {
            $logContents = 'Log file not found.';
        } else {
            $logContents = File::get($logPath);
        }

        $maxLength = 100000; // ~100 KB limit
        if (strlen($logContents) > $maxLength) {
            $logContents = substr($logContents, -$maxLength);
        }

        return view('logs.show', ['logContents' => $logContents]);
    }
}
