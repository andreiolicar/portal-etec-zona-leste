<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InactiveAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->professor()->inactive()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_is_logged_out_and_redirected_to_login(): void
    {
        $user = User::factory()->professor()->inactive()->create();

        $response = $this->actingAs($user)->get('/professor');

        $response
            ->assertRedirect(route('login', absolute: false))
            ->assertSessionHas('status', 'Sua conta está inativa. Procure a administração da escola.');

        $this->assertGuest();
    }
}
