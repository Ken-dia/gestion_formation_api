<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Chapter extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'course_id',
        'title',
        'content',
        'order',
    ];

    // Relations
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function progress()
    {
        return $this->hasMany(Progress::class);
    }

    // Helper methods
    public function isCompletedByUser($userId)
    {
        return $this->progress()->where('user_id', $userId)->where('is_completed', true)->exists();
    }

    public function getCompletionRate()
    {
        $totalEnrolled = $this->course->getStudentCount();
        if ($totalEnrolled === 0) {
            return 0;
        }
        
        $completed = $this->progress()->where('is_completed', true)->count();
        return round(($completed / $totalEnrolled) * 100, 2);
    }
}
