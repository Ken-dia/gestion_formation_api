<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Enrollment extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'course_id',
        'status',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Helper methods
    public function isActive()
    {
        return $this->status === 'enrolled';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isDropped()
    {
        return $this->status === 'dropped';
    }

    public function getProgressPercentage()
    {
        $totalChapters = $this->course->chapters()->count();
        if ($totalChapters === 0) {
            return 0;
        }

        $completedChapters = Progress::where('user_id', $this->user_id)
            ->where('course_id', $this->course_id)
            ->where('is_completed', true)
            ->count();

        return round(($completedChapters / $totalChapters) * 100, 2);
    }
}
