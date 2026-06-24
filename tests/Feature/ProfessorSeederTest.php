<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\ProfessorSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfessorSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_professor_seeder_creates_active_professor_idempotently(): void
    {
        $this->seed(ProfessorSeeder::class);
        $this->seed(ProfessorSeeder::class);

        $professors = User::query()
            ->where('email', env('SEED_PROFESSOR_EMAIL', 'professor@etec.local'))
            ->get();

        $this->assertCount(1, $professors);
        $this->assertSame(UserRole::Professor, $professors->first()->role);
        $this->assertTrue($professors->first()->isActive());
    }

    public function test_seeded_professor_can_login(): void
    {
        $this->seed(ProfessorSeeder::class);

        $response = $this->post('/login', [
            'email' => env('SEED_PROFESSOR_EMAIL', 'professor@etec.local'),
            'password' => env('SEED_PROFESSOR_PASSWORD', 'alterar-senha'),
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
