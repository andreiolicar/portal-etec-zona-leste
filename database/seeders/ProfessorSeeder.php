<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProfessorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => env('SEED_PROFESSOR_EMAIL', 'professor@etec.local')],
            [
                'name' => env('SEED_PROFESSOR_NAME', 'Professor ETEC'),
                'password' => Hash::make(env('SEED_PROFESSOR_PASSWORD', 'alterar-senha')),
                'role' => UserRole::Professor,
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
    }
}
