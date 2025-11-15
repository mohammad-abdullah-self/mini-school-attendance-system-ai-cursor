<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Student routes
    Route::apiResource('students', StudentController::class);

    // Attendance routes
    Route::post('/attendance/bulk', [AttendanceController::class, 'bulkRecord']);
    Route::get('/attendance/report/{month}/{class}', [AttendanceController::class, 'monthlyReport']);
    Route::get('/attendance/statistics', [AttendanceController::class, 'statistics']);
    Route::get('/attendance/today-summary', [AttendanceController::class, 'todaySummary']);
    Route::get('/attendance/students', [AttendanceController::class, 'getStudentsForAttendance']);
    Route::get('/attendance/student/{studentId}', [AttendanceController::class, 'studentHistory']);
});

