<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ChapterController extends Controller
{
    /**
     * Display chapters for a specific course.
     */
    public function index(Request $request, string $courseId): JsonResponse
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        $chapters = Chapter::where('course_id', $courseId)
            ->orderBy('order')
            ->get();

        return response()->json([
            'message' => 'Chapters retrieved successfully',
            'data' => $chapters
        ]);
    }

    /**
     * Store a newly created chapter.
     */
    public function store(Request $request, string $courseId): JsonResponse
    {
        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'message' => 'Course not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'order' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if order already exists for this course
        $existingChapter = Chapter::where('course_id', $courseId)
            ->where('order', $request->order)
            ->first();

        if ($existingChapter) {
            return response()->json([
                'message' => 'A chapter with this order already exists for this course'
            ], 422);
        }

        $chapter = Chapter::create([
            'course_id' => $courseId,
            'title' => $request->title,
            'content' => $request->content,
            'order' => $request->order,
        ]);

        return response()->json([
            'message' => 'Chapter created successfully',
            'data' => $chapter->load('course')
        ], 201);
    }

    /**
     * Display the specified chapter.
     */
    public function show(string $id): JsonResponse
    {
        $chapter = Chapter::with(['course', 'progress'])->find($id);

        if (!$chapter) {
            return response()->json([
                'message' => 'Chapter not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Chapter retrieved successfully',
            'data' => $chapter
        ]);
    }

    /**
     * Update the specified chapter.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $chapter = Chapter::find($id);

        if (!$chapter) {
            return response()->json([
                'message' => 'Chapter not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'order' => 'sometimes|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if new order conflicts with existing chapters
        if ($request->has('order')) {
            $existingChapter = Chapter::where('course_id', $chapter->course_id)
                ->where('order', $request->order)
                ->where('id', '!=', $id)
                ->first();

            if ($existingChapter) {
                return response()->json([
                    'message' => 'A chapter with this order already exists for this course'
                ], 422);
            }
        }

        $chapter->update($request->all());

        return response()->json([
            'message' => 'Chapter updated successfully',
            'data' => $chapter->fresh(['course'])
        ]);
    }

    /**
     * Remove the specified chapter.
     */
    public function destroy(string $id): JsonResponse
    {
        $chapter = Chapter::find($id);

        if (!$chapter) {
            return response()->json([
                'message' => 'Chapter not found'
            ], 404);
        }

        $chapter->delete();

        return response()->json([
            'message' => 'Chapter deleted successfully'
        ]);
    }
}
