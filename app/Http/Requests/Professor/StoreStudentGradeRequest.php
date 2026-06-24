<?php

namespace App\Http\Requests\Professor;

use App\Enums\GradeConcept;
use App\Models\StudentProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentGradeRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'bimester' => (int) $this->route('bimester'),
        ]);
    }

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
            'bimester' => ['required', 'integer', Rule::in([1, 2, 3, 4])],
            'concept' => ['required', Rule::enum(GradeConcept::class)],
            'observation' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function bimester(): int
    {
        return (int) $this->validated('bimester');
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'bimester' => 'bimestre',
            'concept' => 'conceito',
            'observation' => 'observação',
        ];
    }
}
