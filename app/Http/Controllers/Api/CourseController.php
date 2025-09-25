<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Course::with(['teacher', 'chapters']);

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Filter by teacher
        if ($request->has('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by active courses
        if ($request->has('active') && $request->active) {
            $now = now()->toDateString();
            $query->where('start_date', '<=', $now)
                  ->where('end_date', '>=', $now);
        }

        $courses = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'message' => 'Courses retrieved successfully',
            'data' => $courses
        ]);
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'teacher_id' => 'required|uuid|exists:users,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify that the teacher has the correct role
        $teacher = User::find($request->teacher_id);
        if (!$teacher->isTeacher() && !$teacher->isAdmin()) {
            return response()->json([
                'message' => 'The selected user is not a teacher'
            ], 422);
        }

        $course = Course::create($request->all());

        return response()->json([
            'message' => 'Course created successfully',
            'data' => $course->load(['teacher', 'chapters'])
        ], 201);
    }

    /**
     * Display the specified course.
     */
    public function show(string $id): JsonResponse
    {
        $course = Course::with(['teacher', 'chapters', 'enrollments.user', 'students'])->find($id);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Course retrieved successfully',
            'data' => $course
        ]);
    }

    /**
     * Update the specified course.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'category' => 'sometimes|string|max:255',
            'teacher_id' => 'sometimes|uuid|exists:users,id',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Verify teacher role if teacher_id is being updated
        if ($request->has('teacher_id')) {
            $teacher = User::find($request->teacher_id);
            if (!$teacher->isTeacher() && !$teacher->isAdmin()) {
                return response()->json([
                    'message' => 'The selected user is not a teacher'
                ], 422);
            }
        }

        $course->update($request->all());

        return response()->json([
            'message' => 'Course updated successfully',
            'data' => $course->fresh(['teacher', 'chapters'])
        ]);
    }

    /**
     * Remove the specified course.
     */
    public function destroy(string $id): JsonResponse
    {
        $course = Course::find($id);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        $course->delete();

        return response()->json([
            'message' => 'Course deleted successfully'
        ]);
    }
}
