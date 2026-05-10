<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API is working'
    ]);
});

Route::prefix('admins')->group(base_path('routes/admin.php'));
Route::prefix('students')->group(base_path('routes/student.php'));
Route::prefix('instructors')->group(base_path('routes/instructor.php'));
