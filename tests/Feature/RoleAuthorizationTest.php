<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_professor_accesses_professor_dashboard(): void
    {
        $professor = User::factory()->professor()->create();

        $this->actingAs($professor)
            ->get('/professor')
            ->assertOk()
            ->assertSee('Painel do Professor');
    }

    public function test_professor_cannot_access_aluno_dashboard(): void
    {
        $professor = User::factory()->professor()->create();

        $this->actingAs($professor)
            ->get('/aluno')
            ->assertForbidden();
    }

    public function test_aluno_accesses_aluno_dashboard(): void
    {
        $aluno = User::factory()->aluno()->create();

        $this->actingAs($aluno)
            ->get('/aluno')
            ->assertOk()
            ->assertSee('Painel do Aluno');
    }

    public function test_aluno_cannot_access_professor_dashboard(): void
    {
        $aluno = User::factory()->aluno()->create();

        $this->actingAs($aluno)
            ->get('/professor')
            ->assertForbidden();
    }

    public function test_dashboard_redirects_professor_to_professor_dashboard(): void
    {
        $professor = User::factory()->professor()->create();

        $this->actingAs($professor)
            ->get('/dashboard')
            ->assertRedirect(route('professor.dashboard', absolute: false));
    }

    public function test_dashboard_redirects_aluno_to_aluno_dashboard(): void
    {
        $aluno = User::factory()->aluno()->create();

        $this->actingAs($aluno)
            ->get('/dashboard')
            ->assertRedirect(route('aluno.dashboard', absolute: false));
    }
}
