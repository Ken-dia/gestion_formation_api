<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;

class EnrollmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get courses and students
        $courses = Course::all();
        $students = User::where('role', 'student')->get();

        // Enroll students in courses
        foreach ($students as $student) {
            // Each student enrolls in 1-2 random courses
            $coursesToEnroll = $courses->random(rand(1, 2));
            
            foreach ($coursesToEnroll as $course) {
                Enrollment::create([
                    'user_id' => $student->id,
                    'course_id' => $course->id,
                    'status' => 'enrolled',
                ]);
            }
        }

        // Create some completed enrollments
        $completedEnrollments = Enrollment::inRandomOrder()->limit(2)->get();
        foreach ($completedEnrollments as $enrollment) {
            $enrollment->update(['status' => 'completed']);
        }

        // Create some dropped enrollments
        $droppedEnrollments = Enrollment::where('status', 'enrolled')
            ->inRandomOrder()
            ->limit(1)
            ->get();
        foreach ($droppedEnrollments as $enrollment) {
            $enrollment->update(['status' => 'dropped']);
        }
    }
}
