<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here you may register API routes for your application. These routes
| are loaded by the RouteServiceProvider and automatically assigned the "api" middleware group.
| All routes here will have the "/api" prefix automatically.
|
*/

// Example public API route
Route::get('/ping', function () {
    return response()->json(['message' => 'API is working! ✅']);
});

// Example: get logged-in user (uses sanctum or session auth)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Example: protected API routes for admins only
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/students', function () {
        // return list of students
        return response()->json([
            ['id' => 1, 'name' => 'John Doe', 'role' => 'student'],
            ['id' => 2, 'name' => 'Jane Smith', 'role' => 'student'],
        ]);
    });

    Route::get('/teachers', function () {
        // return list of teachers
        return response()->json([
            ['id' => 1, 'name' => 'Mr. Alvarez', 'role' => 'teacher'],
        ]);
    });
});
