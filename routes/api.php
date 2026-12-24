<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;


// ================= PUBLIC ROUTES =================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// ================= PROTECTED ROUTES =================

Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);


    // ================= STUDENT =================

    // Student views own profile
    Route::middleware(['auth:sanctum', 'role:student'])->group(function () {

        // Student can view own profile
        Route::get('/student/profile', [StudentController::class, 'profile']);
    });

    // Admin and Teacher manage students
    Route::middleware('role:admin,teacher')->group(function () {

        Route::apiResource('/students', StudentController::class);
    });


    // ================= TEACHER =================

    // Teacher views own profile
    Route::get('/teacher/profile', [TeacherController::class, 'profile'])
        ->middleware('role:teacher');

    // Admin manages teachers
    Route::middleware('role:admin')->group(function () {

        Route::apiResource('/teachers', TeacherController::class);
    });
});
