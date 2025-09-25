<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Progress;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ProgressController extends Controller
{
    /**
     * Mark a chapter as completed for a user.
     */
    public function completeChapter(Request $request, string $courseId, string $chapterId): JsonResponse
    {
        $course = Course::find($courseId);
        $chapter = Chapter::find($chapterId);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        if (!$chapter) {
            return response()->json([
                'message' => 'Chapter not found'
            ], 404);
        }

        if ($chapter->course_id !== $courseId) {
            return response()->json([
                'message' => 'Chapter does not belong to this course'
            ], 422);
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

        // Check if user is enrolled in the course
        $enrollment = Enrollment::where('user_id', $request->user_id)
            ->where('course_id', $courseId)
            ->where('status', 'enrolled')
            ->first();

        if (!$enrollment) {
            return response()->json([
                'message' => 'User is not enrolled in this course'
            ], 422);
        }

        // Find or create progress record
        $progress = Progress::firstOrCreate(
            [
                'user_id' => $request->user_id,
                'course_id' => $courseId,
                'chapter_id' => $chapterId,
            ],
            [
                'is_completed' => false,
            ]
        );

        $progress->markAsCompleted();

        // Check if all chapters are completed to update enrollment status
        $totalChapters = Chapter::where('course_id', $courseId)->count();
        $completedChapters = Progress::where('user_id', $request->user_id)
            ->where('course_id', $courseId)
            ->where('is_completed', true)
            ->count();

        if ($totalChapters === $completedChapters) {
            $enrollment->update(['status' => 'completed']);
        }

        return response()->json([
            'message' => 'Chapter marked as completed',
            'data' => $progress->load(['user', 'course', 'chapter']),
            'course_completed' => $totalChapters === $completedChapters
        ]);
    }

    /**
     * Get progress for a specific user.
     */
    public function userProgress(string $userId): JsonResponse
    {
        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        $progress = Progress::with(['course.teacher', 'chapter'])
            ->where('user_id', $userId)
            ->get()
            ->groupBy('course_id');

        $formattedProgress = [];
        foreach ($progress as $courseId => $courseProgress) {
            $course = $courseProgress->first()->course;
            $totalChapters = Chapter::where('course_id', $courseId)->count();
            $completedChapters = $courseProgress->where('is_completed', true)->count();
            
            $formattedProgress[] = [
                'course' => $course,
                'total_chapters' => $totalChapters,
                'completed_chapters' => $completedChapters,
                'progress_percentage' => $totalChapters > 0 ? round(($completedChapters / $totalChapters) * 100, 2) : 0,
                'chapters_progress' => $courseProgress->values()
            ];
        }

        return response()->json([
            'message' => 'User progress retrieved successfully',
            'data' => $formattedProgress
        ]);
    }

    /**
     * Get progress for a specific course.
     */
    public function courseProgress(string $courseId): JsonResponse
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        $enrolledUsers = Enrollment::where('course_id', $courseId)
            ->where('status', 'enrolled')
            ->pluck('user_id');

        $progress = Progress::with(['user', 'chapter'])
            ->where('course_id', $courseId)
            ->whereIn('user_id', $enrolledUsers)
            ->get()
            ->groupBy('user_id');

        $totalChapters = Chapter::where('course_id', $courseId)->count();

        $formattedProgress = [];
        foreach ($progress as $userId => $userProgress) {
            $user = $userProgress->first()->user;
            $completedChapters = $userProgress->where('is_completed', true)->count();
            
            $formattedProgress[] = [
                'user' => $user,
                'total_chapters' => $totalChapters,
                'completed_chapters' => $completedChapters,
                'progress_percentage' => $totalChapters > 0 ? round(($completedChapters / $totalChapters) * 100, 2) : 0,
                'chapters_progress' => $userProgress->values()
            ];
        }

        return response()->json([
            'message' => 'Course progress retrieved successfully',
            'data' => $formattedProgress
        ]);
    }

    /**
     * Reset chapter progress (mark as incomplete).
     */
    public function resetChapter(Request $request, string $courseId, string $chapterId): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|uuid|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $progress = Progress::where('user_id', $request->user_id)
            ->where('course_id', $courseId)
            ->where('chapter_id', $chapterId)
            ->first();

        if (!$progress) {
            return response()->json([
                'message' => 'Progress record not found'
            ], 404);
        }

        $progress->markAsIncomplete();

        return response()->json([
            'message' => 'Chapter progress reset successfully',
            'data' => $progress->load(['user', 'course', 'chapter'])
        ]);
    }
}
