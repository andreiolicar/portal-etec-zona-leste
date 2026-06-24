<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Professor\StoreStudentGradeRequest;
use App\Models\Grade;
use App\Models\StudentProfile;
use Illuminate\Http\RedirectResponse;

class StudentGradeController extends Controller
{
    public function store(StoreStudentGradeRequest $request, StudentProfile $studentProfile, int $bimester): RedirectResponse
    {
        // The database unique index also protects the one-grade-per-bimester rule.
        Grade::query()->updateOrCreate(
            [
                'student_profile_id' => $studentProfile->id,
                'bimester' => $request->bimester(),
            ],
            [
                'professor_id' => $request->user()->id,
                'concept' => $request->validated('concept'),
                'observation' => $request->validated('observation'),
            ],
        );

        return redirect()
            ->route('professor.students.show', $studentProfile)
            ->with('success', "{$bimester}º bimestre salvo com sucesso.");
    }
}
