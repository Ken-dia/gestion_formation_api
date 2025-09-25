<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Chapter;
use App\Models\Course;

class ChapterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get courses
        $laravelCourse = Course::where('title', 'Introduction à Laravel')->first();
        $jsCourse = Course::where('title', 'JavaScript Avancé')->first();
        $designCourse = Course::where('title', 'Design UX/UI')->first();

        // Laravel course chapters
        Chapter::create([
            'course_id' => $laravelCourse->id,
            'title' => 'Installation et Configuration',
            'content' => 'Dans ce chapitre, nous allons apprendre à installer Laravel et configurer notre environnement de développement.',
            'order' => 1,
        ]);

        Chapter::create([
            'course_id' => $laravelCourse->id,
            'title' => 'Routing et Controllers',
            'content' => 'Découvrez comment créer des routes et des contrôleurs pour gérer les requêtes HTTP.',
            'order' => 2,
        ]);

        Chapter::create([
            'course_id' => $laravelCourse->id,
            'title' => 'Eloquent ORM',
            'content' => 'Apprenez à utiliser Eloquent pour interagir avec votre base de données de manière élégante.',
            'order' => 3,
        ]);

        // JavaScript course chapters
        Chapter::create([
            'course_id' => $jsCourse->id,
            'title' => 'ES6+ Features',
            'content' => 'Explorez les nouvelles fonctionnalités d\'ECMAScript 6 et versions ultérieures.',
            'order' => 1,
        ]);

        Chapter::create([
            'course_id' => $jsCourse->id,
            'title' => 'Programmation Asynchrone',
            'content' => 'Maîtrisez les Promises, async/await et la gestion des opérations asynchrones.',
            'order' => 2,
        ]);

        Chapter::create([
            'course_id' => $jsCourse->id,
            'title' => 'Modules et Bundling',
            'content' => 'Apprenez à organiser votre code avec les modules ES6 et les outils de bundling.',
            'order' => 3,
        ]);

        // Design course chapters
        Chapter::create([
            'course_id' => $designCourse->id,
            'title' => 'Principes de l\'UX',
            'content' => 'Découvrez les principes fondamentaux de l\'expérience utilisateur.',
            'order' => 1,
        ]);

        Chapter::create([
            'course_id' => $designCourse->id,
            'title' => 'Design d\'Interface',
            'content' => 'Apprenez à créer des interfaces utilisateur attrayantes et fonctionnelles.',
            'order' => 2,
        ]);

        Chapter::create([
            'course_id' => $designCourse->id,
            'title' => 'Prototypage et Tests',
            'content' => 'Maîtrisez les techniques de prototypage et de test utilisateur.',
            'order' => 3,
        ]);
    }
}
