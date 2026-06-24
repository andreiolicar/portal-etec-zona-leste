<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Portal ETEC Zona Leste');
    }

    public function test_missing_route_returns_custom_not_found_page(): void
    {
        $response = $this->get('/rota-inexistente');

        $response
            ->assertNotFound()
            ->assertSee('Página não encontrada');
    }

    public function test_guest_cannot_access_protected_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login', absolute: false));
        $this->get('/professor')->assertRedirect(route('login', absolute: false));
        $this->get('/aluno')->assertRedirect(route('login', absolute: false));
    }
}
