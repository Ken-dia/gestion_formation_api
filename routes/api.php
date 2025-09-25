<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\ChapterController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\ProgressController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication routes (public)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    
    // Protected auth routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Users routes
    Route::apiResource('users', UserController::class);
    Route::get('users/{id}/enrollments', [UserController::class, 'enrollments']);
    Route::get('users/{id}/progress', [UserController::class, 'progress']);
    
    // Courses routes
    Route::apiResource('courses', CourseController::class);
    
    // Chapters routes (nested under courses)
    Route::get('courses/{course_id}/chapters', [ChapterController::class, 'index']);
    Route::post('courses/{course_id}/chapters', [ChapterController::class, 'store']);
    Route::get('chapters/{id}', [ChapterController::class, 'show']);
    Route::put('chapters/{id}', [ChapterController::class, 'update']);
    Route::delete('chapters/{id}', [ChapterController::class, 'destroy']);
    
    // Enrollments routes
    Route::post('courses/{course_id}/enroll', [EnrollmentController::class, 'enroll']);
    Route::delete('enrollments/{id}', [EnrollmentController::class, 'destroy']);
    Route::put('enrollments/{id}/status', [EnrollmentController::class, 'updateStatus']);
    Route::get('users/{user_id}/enrollments', [EnrollmentController::class, 'userEnrollments']);
    Route::get('courses/{course_id}/enrollments', [EnrollmentController::class, 'courseEnrollments']);
    
    // Progress routes
    Route::post('courses/{course_id}/chapters/{chapter_id}/complete', [ProgressController::class, 'completeChapter']);
    Route::post('courses/{course_id}/chapters/{chapter_id}/reset', [ProgressController::class, 'resetChapter']);
    Route::get('users/{user_id}/progress', [ProgressController::class, 'userProgress']);
    Route::get('courses/{course_id}/progress', [ProgressController::class, 'courseProgress']);
});

// Public routes (no authentication required)
Route::get('courses', [CourseController::class, 'index']); // Allow public course listing
Route::get('courses/{id}', [CourseController::class, 'show']); // Allow public course details
