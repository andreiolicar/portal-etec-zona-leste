<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Desenvolvimento de Sistemas',
                'slug' => 'desenvolvimento-de-sistemas',
                'description' => 'Curso demonstrativo voltado a lógica de programação, desenvolvimento web, banco de dados e construção de sistemas.',
            ],
            [
                'name' => 'Administração',
                'slug' => 'administracao',
                'description' => 'Curso demonstrativo voltado a organização, processos administrativos, gestão e rotinas de apoio empresarial.',
            ],
            [
                'name' => 'Logística',
                'slug' => 'logistica',
                'description' => 'Curso demonstrativo voltado a planejamento, transporte, armazenagem e controle de fluxos operacionais.',
            ],
        ];

        foreach ($courses as $course) {
            Course::query()->updateOrCreate(
                ['slug' => $course['slug']],
                [
                    'name' => $course['name'],
                    'description' => $course['description'],
                    'is_active' => true,
                ],
            );
        }
    }
}
