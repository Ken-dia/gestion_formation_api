<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            'teacher_id' => $this->teacher_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'is_active' => $this->isActive(),
            'student_count' => $this->getStudentCount(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            
            // Conditional relationships
            'teacher' => new UserResource($this->whenLoaded('teacher')),
            'chapters' => ChapterResource::collection($this->whenLoaded('chapters')),
            'enrollments' => EnrollmentResource::collection($this->whenLoaded('enrollments')),
            'students' => UserResource::collection($this->whenLoaded('students')),
        ];
    }
}
