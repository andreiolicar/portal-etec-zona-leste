<?php

namespace Tests\Feature;

use App\Enums\GradeConcept;
use App\Models\Course;
use App\Models\Grade;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AcademicDomainTest extends TestCase
{
    use RefreshDatabase;

    public function test_rm_cannot_be_duplicated(): void
    {
        $profile = StudentProfile::factory()->create(['rm' => '123456']);

        $this->expectException(QueryException::class);

        StudentProfile::factory()->create([
            'rm' => $profile->rm,
        ]);
    }

    public function test_user_cannot_have_two_student_profiles(): void
    {
        $user = User::factory()->aluno()->create();
        StudentProfile::factory()->create(['user_id' => $user->id]);

        $this->expectException(QueryException::class);

        StudentProfile::factory()->create(['user_id' => $user->id]);
    }

    public function test_course_slug_cannot_be_duplicated(): void
    {
        Course::factory()->create(['slug' => 'desenvolvimento-de-sistemas']);

        $this->expectException(QueryException::class);

        Course::factory()->create(['slug' => 'desenvolvimento-de-sistemas']);
    }

    public function test_invalid_user_role_fails_in_database(): void
    {
        $this->expectException(QueryException::class);

        DB::table('users')->insert([
            'name' => 'Usuario Invalido',
            'email' => 'invalido@example.test',
            'password' => 'hash-local',
            'role' => 'coordenador',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_student_cannot_receive_two_grades_for_same_bimester(): void
    {
        $profile = StudentProfile::factory()->create();
        Grade::factory()->create([
            'student_profile_id' => $profile->id,
            'bimester' => 1,
        ]);

        $this->expectException(QueryException::class);

        Grade::factory()->create([
            'student_profile_id' => $profile->id,
            'bimester' => 1,
        ]);
    }

    public function test_invalid_bimester_fails_in_database(): void
    {
        $profile = StudentProfile::factory()->create();
        $professor = User::factory()->professor()->create();

        $this->expectException(QueryException::class);

        DB::table('grades')->insert([
            'student_profile_id' => $profile->id,
            'professor_id' => $professor->id,
            'bimester' => 5,
            'concept' => 'B',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_invalid_concept_fails_in_database(): void
    {
        $profile = StudentProfile::factory()->create();
        $professor = User::factory()->professor()->create();

        $this->expectException(QueryException::class);

        DB::table('grades')->insert([
            'student_profile_id' => $profile->id,
            'professor_id' => $professor->id,
            'bimester' => 1,
            'concept' => 'A',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_grade_concept_is_persisted_as_enum(): void
    {
        $grade = Grade::factory()->create([
            'concept' => GradeConcept::MB,
        ]);

        $this->assertSame(GradeConcept::MB, $grade->refresh()->concept);
        $this->assertSame('Muito Bom', $grade->concept->label());
    }

    public function test_eloquent_relationships_work(): void
    {
        $professor = User::factory()->professor()->create();
        $aluno = User::factory()->aluno()->create();
        $course = Course::factory()->create();
        $profile = StudentProfile::factory()->create([
            'user_id' => $aluno->id,
            'course_id' => $course->id,
        ]);
        $grade = Grade::factory()->create([
            'student_profile_id' => $profile->id,
            'professor_id' => $professor->id,
            'concept' => GradeConcept::B,
        ]);

        $this->assertTrue($aluno->studentProfile->is($profile));
        $this->assertTrue($course->studentProfiles->contains($profile));
        $this->assertTrue($profile->user->is($aluno));
        $this->assertTrue($profile->course->is($course));
        $this->assertTrue($profile->grades->contains($grade));
        $this->assertTrue($grade->studentProfile->is($profile));
        $this->assertTrue($grade->professor->is($professor));
        $this->assertTrue($professor->gradesGiven->contains($grade));
    }
}
