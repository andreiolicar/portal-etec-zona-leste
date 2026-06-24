<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            ['name' => 'Desenvolvimento de Sistemas', 'slug' => 'desenvolvimento-de-sistemas'],
            ['name' => 'Administração', 'slug' => 'administracao'],
            ['name' => 'Logística', 'slug' => 'logistica'],
        ];

        foreach ($courses as $course) {
            Course::query()->updateOrCreate(
                ['slug' => $course['slug']],
                [
                    'name' => $course['name'],
                    'description' => 'Curso de desenvolvimento para testes locais do portal.',
                    'is_active' => true,
                ],
            );
        }
    }
}
