<?php

namespace App\Http\Requests\Professor;

use App\Models\StudentProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $studentProfile = $this->route('studentProfile');

        return $this->user()?->isProfessor() === true
            && $studentProfile instanceof StudentProfile
            && $studentProfile->user->isAluno();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var StudentProfile $studentProfile */
        $studentProfile = $this->route('studentProfile');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($studentProfile->user_id),
            ],
            'course_id' => ['required', Rule::exists('courses', 'id')->where('is_active', true)],
            'rm' => [
                'required',
                'string',
                'max:30',
                Rule::unique('student_profiles', 'rm')->ignore($studentProfile->id),
            ],
            'class_name' => ['required', 'string', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nome',
            'email' => 'e-mail',
            'course_id' => 'curso',
            'rm' => 'RM',
            'class_name' => 'turma',
        ];
    }
}
