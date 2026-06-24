<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_respond(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Portal ETEC Zona Leste');
        $this->get(route('courses.index'))->assertOk()->assertSee('Cursos ativos');
        $this->get(route('events.index'))->assertOk()->assertSee('Eventos publicados');
        $this->get(route('contact.create'))->assertOk()->assertSee('Contato e interesse');
    }

    public function test_courses_page_shows_only_active_courses(): void
    {
        Course::factory()->create([
            'name' => 'Curso Ativo',
            'description' => 'Descrição ativa',
            'is_active' => true,
        ]);
        Course::factory()->create([
            'name' => 'Curso Inativo',
            'description' => 'Descrição inativa',
            'is_active' => false,
        ]);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Curso Ativo')
            ->assertDontSee('Curso Inativo');
    }

    public function test_events_page_shows_only_published_events_ordered_by_date(): void
    {
        Event::factory()->create([
            'title' => 'Evento Futuro',
            'starts_at' => now()->addDays(10),
            'is_published' => true,
        ]);
        Event::factory()->create([
            'title' => 'Evento Primeiro',
            'starts_at' => now()->addDays(2),
            'is_published' => true,
        ]);
        Event::factory()->unpublished()->create([
            'title' => 'Evento Interno',
            'starts_at' => now()->addDay(),
        ]);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSeeInOrder(['Evento Primeiro', 'Evento Futuro'])
            ->assertDontSee('Evento Interno');
    }

    public function test_valid_contact_form_stores_message(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Visitante Teste',
            'email' => 'visitante@example.test',
            'subject' => 'Interesse no portal',
            'message' => 'Mensagem enviada para teste.',
        ])
            ->assertRedirect(route('contact.create', absolute: false))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Visitante Teste',
            'email' => 'visitante@example.test',
            'subject' => 'Interesse no portal',
            'message' => 'Mensagem enviada para teste.',
        ]);
    }

    public function test_invalid_contact_form_returns_errors(): void
    {
        $this->from(route('contact.create'))
            ->post(route('contact.store'), [
                'name' => '',
                'email' => 'email-invalido',
                'subject' => '',
                'message' => '',
            ])
            ->assertRedirect(route('contact.create', absolute: false))
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_form_contains_csrf_field(): void
    {
        $this->get(route('contact.create'))
            ->assertOk()
            ->assertSee('name="_token"', false);
    }

    public function test_professor_can_access_contact_messages(): void
    {
        $professor = User::factory()->professor()->create();
        ContactMessage::factory()->create([
            'name' => 'Visitante',
            'subject' => 'Mensagem recebida',
        ]);

        $this->actingAs($professor)
            ->get(route('professor.contact-messages.index'))
            ->assertOk()
            ->assertSee('Mensagens Recebidas')
            ->assertSee('Mensagem recebida');
    }

    public function test_aluno_and_visitor_cannot_access_contact_messages(): void
    {
        $aluno = User::factory()->aluno()->create();

        $this->actingAs($aluno)
            ->get(route('professor.contact-messages.index'))
            ->assertForbidden();

        $this->app['auth']->guard()->logout();

        $this->get(route('professor.contact-messages.index'))
            ->assertRedirect(route('login', absolute: false));
    }

    public function test_fallback_returns_not_found(): void
    {
        $this->get('/pagina-publica-inexistente')
            ->assertNotFound()
            ->assertSee('Página não encontrada');
    }
}
