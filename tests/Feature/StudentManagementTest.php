<?php

namespace Tests\Feature;

use App\Enums\GradeConcept;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\Grade;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_professor_creates_student_and_profile_together(): void
    {
        $professor = User::factory()->professor()->create();
        $course = Course::factory()->create();

        $response = $this->actingAs($professor)->post(route('professor.students.store'), [
            'name' => 'Aluno Novo',
            'email' => 'aluno.novo@example.test',
            'password' => 'senha-segura',
            'password_confirmation' => 'senha-segura',
            'course_id' => $course->id,
            'rm' => '100001',
            'class_name' => '1DS',
        ]);

        $student = User::query()->where('email', 'aluno.novo@example.test')->firstOrFail();

        $response->assertRedirect(route('professor.students.show', $student->studentProfile, absolute: false));
        $this->assertSame(UserRole::Aluno, $student->role);
        $this->assertTrue(Hash::check('senha-segura', $student->password));
        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $student->id,
            'course_id' => $course->id,
            'rm' => '100001',
            'class_name' => '1DS',
        ]);
    }

    public function test_duplicate_email_and_rm_fail_when_creating_student(): void
    {
        $professor = User::factory()->professor()->create();
        $course = Course::factory()->create();
        $existing = $this->studentProfile(['email' => 'duplicado@example.test'], ['rm' => '200001']);

        $this->actingAs($professor)
            ->post(route('professor.students.store'), [
                'name' => 'Outro Aluno',
                'email' => $existing->user->email,
                'password' => 'senha-segura',
                'password_confirmation' => 'senha-segura',
                'course_id' => $course->id,
                'rm' => '200002',
                'class_name' => '1DS',
            ])
            ->assertSessionHasErrors('email');

        $this->actingAs($professor)
            ->post(route('professor.students.store'), [
                'name' => 'Outro Aluno',
                'email' => 'outro@example.test',
                'password' => 'senha-segura',
                'password_confirmation' => 'senha-segura',
                'course_id' => $course->id,
                'rm' => $existing->rm,
                'class_name' => '1DS',
            ])
            ->assertSessionHasErrors('rm');
    }

    public function test_professor_lists_searches_views_and_edits_student(): void
    {
        $professor = User::factory()->professor()->create();
        $course = Course::factory()->create(['name' => 'Desenvolvimento de Sistemas']);
        $newCourse = Course::factory()->create(['name' => 'Logística']);
        $student = $this->studentProfile(
            ['name' => 'Maria Silva', 'email' => 'maria@example.test'],
            ['course_id' => $course->id, 'rm' => '300001', 'class_name' => '1DS']
        );
        $otherStudent = $this->studentProfile(
            ['name' => 'João Santos', 'email' => 'joao@example.test'],
            ['rm' => '300002']
        );

        $this->actingAs($professor)
            ->get(route('professor.students.index'))
            ->assertOk()
            ->assertSee('Maria Silva')
            ->assertSee('João Santos');

        $this->actingAs($professor)
            ->get(route('professor.students.index', ['search' => '300001']))
            ->assertOk()
            ->assertSee('Maria Silva')
            ->assertDontSee('João Santos');

        $this->actingAs($professor)
            ->get(route('professor.students.show', $student))
            ->assertOk()
            ->assertSee('maria@example.test')
            ->assertSee('Desenvolvimento de Sistemas');

        $this->actingAs($professor)
            ->put(route('professor.students.update', $student), [
                'name' => 'Maria Atualizada',
                'email' => 'maria.atualizada@example.test',
                'course_id' => $newCourse->id,
                'rm' => '300010',
                'class_name' => '2DS',
            ])
            ->assertRedirect(route('professor.students.show', $student, absolute: false));

        $this->assertDatabaseHas('users', [
            'id' => $student->user_id,
            'name' => 'Maria Atualizada',
            'email' => 'maria.atualizada@example.test',
            'role' => UserRole::Aluno->value,
        ]);
        $this->assertDatabaseHas('student_profiles', [
            'id' => $student->id,
            'course_id' => $newCourse->id,
            'rm' => '300010',
            'class_name' => '2DS',
        ]);
        $this->assertDatabaseHas('student_profiles', ['id' => $otherStudent->id]);
    }

    public function test_professor_resets_student_password(): void
    {
        $professor = User::factory()->professor()->create();
        $student = $this->studentProfile();

        $this->actingAs($professor)
            ->put(route('professor.students.password.update', $student), [
                'password' => 'nova-senha-segura',
                'password_confirmation' => 'nova-senha-segura',
            ])
            ->assertRedirect(route('professor.students.show', $student, absolute: false));

        $this->assertTrue(Hash::check('nova-senha-segura', $student->user->refresh()->password));
    }

    public function test_professor_activates_and_deactivates_student_without_losing_data(): void
    {
        $professor = User::factory()->professor()->create();
        $student = $this->studentProfile();
        Grade::factory()->create([
            'student_profile_id' => $student->id,
            'professor_id' => $professor->id,
            'bimester' => 1,
            'concept' => GradeConcept::B,
        ]);

        $this->actingAs($professor)
            ->patch(route('professor.students.status.update', $student), ['is_active' => '0'])
            ->assertRedirect(route('professor.students.show', $student, absolute: false));

        $this->assertFalse($student->user->refresh()->isActive());
        $this->assertDatabaseHas('student_profiles', ['id' => $student->id]);
        $this->assertDatabaseHas('grades', [
            'student_profile_id' => $student->id,
            'bimester' => 1,
            'concept' => GradeConcept::B->value,
        ]);

        $this->actingAs($professor)
            ->patch(route('professor.students.status.update', $student), ['is_active' => '1'])
            ->assertRedirect(route('professor.students.show', $student, absolute: false));

        $this->assertTrue($student->user->refresh()->isActive());
    }

    public function test_professor_cannot_deactivate_own_account_through_student_routes(): void
    {
        $professor = User::factory()->professor()->create();
        $course = Course::factory()->create();
        $profile = StudentProfile::factory()->create([
            'user_id' => $professor->id,
            'course_id' => $course->id,
        ]);

        $this->actingAs($professor)
            ->patch("/professor/alunos/{$profile->id}/situacao", ['is_active' => '0'])
            ->assertNotFound();

        $this->assertTrue($professor->refresh()->isActive());
    }

    public function test_professor_creates_and_updates_grade_without_duplicates(): void
    {
        $professor = User::factory()->professor()->create();
        $student = $this->studentProfile();

        $this->actingAs($professor)
            ->put(route('professor.students.grades.store', [$student, 1]), [
                'concept' => GradeConcept::B->value,
                'observation' => 'Primeiro lançamento.',
            ])
            ->assertRedirect(route('professor.students.show', $student, absolute: false));

        $this->actingAs($professor)
            ->put(route('professor.students.grades.store', [$student, 1]), [
                'concept' => GradeConcept::MB->value,
                'observation' => 'Conceito revisado.',
            ])
            ->assertRedirect(route('professor.students.show', $student, absolute: false));

        $this->assertDatabaseCount('grades', 1);
        $this->assertDatabaseHas('grades', [
            'student_profile_id' => $student->id,
            'bimester' => 1,
            'concept' => GradeConcept::MB->value,
            'observation' => 'Conceito revisado.',
        ]);
    }

    public function test_invalid_bimester_and_concept_fail_on_grade_form(): void
    {
        $professor = User::factory()->professor()->create();
        $student = $this->studentProfile();

        $this->actingAs($professor)
            ->from(route('professor.students.show', $student))
            ->put(route('professor.students.grades.store', [$student, 5]), [
                'concept' => GradeConcept::B->value,
            ])
            ->assertRedirect(route('professor.students.show', $student, absolute: false))
            ->assertSessionHasErrors('bimester');

        $this->actingAs($professor)
            ->from(route('professor.students.show', $student))
            ->put(route('professor.students.grades.store', [$student, 1]), [
                'concept' => 'A',
            ])
            ->assertRedirect(route('professor.students.show', $student, absolute: false))
            ->assertSessionHasErrors('concept');
    }

    public function test_aluno_views_only_own_data_and_grades(): void
    {
        $professor = User::factory()->professor()->create();
        $student = $this->studentProfile(
            ['name' => 'Aluno Um', 'email' => 'aluno.um@example.test'],
            ['rm' => '500001', 'class_name' => '1DS']
        );
        $otherStudent = $this->studentProfile(
            ['name' => 'Aluno Dois', 'email' => 'aluno.dois@example.test'],
            ['rm' => '500002', 'class_name' => '2DS']
        );
        Grade::factory()->create([
            'student_profile_id' => $student->id,
            'professor_id' => $professor->id,
            'bimester' => 1,
            'concept' => GradeConcept::R,
        ]);
        Grade::factory()->create([
            'student_profile_id' => $otherStudent->id,
            'professor_id' => $professor->id,
            'bimester' => 1,
            'concept' => GradeConcept::MB,
        ]);

        $this->actingAs($student->user)
            ->get(route('aluno.dashboard'))
            ->assertOk()
            ->assertSee('Aluno Um')
            ->assertSee('500001')
            ->assertSee('Regular')
            ->assertDontSee('aluno.dois@example.test')
            ->assertDontSee('500002');
    }

    public function test_aluno_and_visitors_cannot_access_private_professor_routes(): void
    {
        $student = $this->studentProfile();

        $this->actingAs($student->user)
            ->get(route('professor.students.index'))
            ->assertForbidden();

        $this->app['auth']->guard()->logout();

        $this->get(route('professor.students.index'))
            ->assertRedirect(route('login', absolute: false));

        $this->get(route('aluno.dashboard'))
            ->assertRedirect(route('login', absolute: false));
    }

    /**
     * @param  array<string, mixed>  $userAttributes
     * @param  array<string, mixed>  $profileAttributes
     */
    private function studentProfile(array $userAttributes = [], array $profileAttributes = []): StudentProfile
    {
        $user = User::factory()->aluno()->create($userAttributes);
        $course = Course::factory()->create();

        return StudentProfile::factory()->create(array_merge([
            'user_id' => $user->id,
            'course_id' => $course->id,
        ], $profileAttributes));
    }
}
