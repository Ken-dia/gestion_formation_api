<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class EnrollmentController extends Controller
{
    /**
     * Enroll a student in a course.
     */
    public function enroll(Request $request, string $courseId): JsonResponse
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|uuid|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::find($request->user_id);

        // Check if user is a student
        if (!$user->isStudent()) {
            return response()->json([
                'message' => 'Only students can be enrolled in courses'
            ], 422);
        }

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', $request->user_id)
            ->where('course_id', $courseId)
            ->first();

        if ($existingEnrollment) {
            return response()->json([
                'message' => 'User is already enrolled in this course',
                'data' => $existingEnrollment
            ], 409);
        }

        $enrollment = Enrollment::create([
            'user_id' => $request->user_id,
            'course_id' => $courseId,
            'status' => 'enrolled'
        ]);

        return response()->json([
            'message' => 'User enrolled successfully',
            'data' => $enrollment->load(['user', 'course'])
        ], 201);
    }

    /**
     * Cancel an enrollment.
     */
    public function destroy(string $id): JsonResponse
    {
        $enrollment = Enrollment::find($id);

        if (!$enrollment) {
            return response()->json([
                'message' => 'Enrollment not found'
            ], 404);
        }

        $enrollment->update(['status' => 'dropped']);

        return response()->json([
            'message' => 'Enrollment cancelled successfully',
            'data' => $enrollment->fresh(['user', 'course'])
        ]);
    }

    /**
     * Update enrollment status.
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $enrollment = Enrollment::find($id);

        if (!$enrollment) {
            return response()->json([
                'message' => 'Enrollment not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:enrolled,completed,dropped',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $enrollment->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Enrollment status updated successfully',
            'data' => $enrollment->fresh(['user', 'course'])
        ]);
    }

    /**
     * Get enrollments for a specific user.
     */
    public function userEnrollments(string $userId): JsonResponse
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $enrollments = Enrollment::with(['course.teacher', 'course.chapters'])
            ->where('user_id', $userId)
            ->get();

        return response()->json([
            'message' => 'User enrollments retrieved successfully',
            'data' => $enrollments
        ]);
    }

    /**
     * Get enrollments for a specific course.
     */
    public function courseEnrollments(string $courseId): JsonResponse
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        $enrollments = Enrollment::with(['user'])
            ->where('course_id', $courseId)
            ->get();

        return response()->json([
            'message' => 'Course enrollments retrieved successfully',
            'data' => $enrollments
        ]);
    }
}
