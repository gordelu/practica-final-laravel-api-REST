<?php

use App\Http\Controllers\AcademyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseStudentController;
use App\Http\Controllers\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Públicas: no necesitan token
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/academy/{academy}/courses', [AcademyController::class, 'courses']);

// Protegidas: necesitan "Authorization: Bearer <token>"
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('academies', AcademyController::class);
    Route::apiResource('courses', CourseController::class);
    Route::apiResource('students', StudentController::class);

    Route::get('/course/{course}/students', [CourseController::class, 'students']);
    Route::post('/courses/{course}/enroll/{student}', [CourseStudentController::class, 'store']);
    Route::delete('/courses/{course}/unenroll/{student}', [CourseStudentController::class, 'destroy']);
});
