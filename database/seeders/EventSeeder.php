<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Mostra de Projetos Acadêmicos',
                'slug' => 'mostra-de-projetos-academicos',
                'description' => 'Evento demonstrativo para apresentar trabalhos desenvolvidos pelos estudantes no contexto do portal acadêmico.',
                'location' => 'Auditório da escola',
                'starts_at' => now()->addWeeks(2)->setTime(19, 0),
                'ends_at' => now()->addWeeks(2)->setTime(21, 30),
                'is_published' => true,
            ],
            [
                'title' => 'Encontro de Tecnologia',
                'slug' => 'encontro-de-tecnologia',
                'description' => 'Atividade demonstrativa voltada a conversas sobre desenvolvimento, carreira e projetos técnicos.',
                'location' => 'Laboratório de informática',
                'starts_at' => now()->addMonth()->setTime(14, 0),
                'ends_at' => null,
                'is_published' => true,
            ],
            [
                'title' => 'Reunião Administrativa Interna',
                'slug' => 'reuniao-administrativa-interna',
                'description' => 'Registro demonstrativo não publicado para validar o filtro da página pública.',
                'location' => 'Sala administrativa',
                'starts_at' => now()->addDays(10)->setTime(10, 0),
                'ends_at' => null,
                'is_published' => false,
            ],
        ];

        foreach ($events as $event) {
            Event::query()->updateOrCreate(
                ['slug' => $event['slug']],
                $event,
            );
        }
    }
}
