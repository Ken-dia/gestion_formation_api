<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\User;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get teachers
        $teacher1 = User::where('email', 'jean.dupont@example.com')->first();
        $teacher2 = User::where('email', 'marie.martin@example.com')->first();

        // Create courses
        Course::create([
            'title' => 'Introduction à Laravel',
            'description' => 'Apprenez les bases du framework Laravel pour développer des applications web modernes.',
            'category' => 'Développement Web',
            'teacher_id' => $teacher1->id,
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(37),
        ]);

        Course::create([
            'title' => 'JavaScript Avancé',
            'description' => 'Maîtrisez les concepts avancés de JavaScript : ES6+, async/await, modules, et plus encore.',
            'category' => 'Programmation',
            'teacher_id' => $teacher2->id,
            'start_date' => now()->addDays(14),
            'end_date' => now()->addDays(44),
        ]);

        Course::create([
            'title' => 'Design UX/UI',
            'description' => 'Découvrez les principes du design d\'expérience utilisateur et d\'interface utilisateur.',
            'category' => 'Design',
            'teacher_id' => $teacher1->id,
            'start_date' => now()->addDays(21),
            'end_date' => now()->addDays(51),
        ]);
    }
}
