<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create teachers
        User::create([
            'name' => 'Jean Dupont',
            'email' => 'jean.dupont@example.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        User::create([
            'name' => 'Marie Martin',
            'email' => 'marie.martin@example.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        // Create students
        $students = [
            ['name' => 'Pierre Durand', 'email' => 'pierre.durand@example.com'],
            ['name' => 'Sophie Leroy', 'email' => 'sophie.leroy@example.com'],
            ['name' => 'Antoine Moreau', 'email' => 'antoine.moreau@example.com'],
            ['name' => 'Camille Simon', 'email' => 'camille.simon@example.com'],
            ['name' => 'Lucas Bernard', 'email' => 'lucas.bernard@example.com'],
        ];

        foreach ($students as $student) {
            User::create([
                'name' => $student['name'],
                'email' => $student['email'],
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);
        }
    }
}
