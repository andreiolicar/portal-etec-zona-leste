<?php

namespace App\Http\Requests\Professor;

use App\Models\StudentProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateStudentPasswordRequest extends FormRequest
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
        return [
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'password' => 'senha',
        ];
    }
}
