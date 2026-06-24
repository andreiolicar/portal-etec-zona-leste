<?php

namespace App\Http\Requests\Professor;

use App\Models\StudentProfile;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $studentProfile = $this->route('studentProfile');

        return $this->user()?->isProfessor() === true
            && $studentProfile instanceof StudentProfile
            && $studentProfile->user->isAluno()
            && $studentProfile->user_id !== $this->user()->id;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'is_active' => ['required', 'boolean'],
        ];
    }
}
