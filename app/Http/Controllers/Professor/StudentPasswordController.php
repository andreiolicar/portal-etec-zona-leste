<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Professor\UpdateStudentPasswordRequest;
use App\Models\StudentProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StudentPasswordController extends Controller
{
    public function edit(StudentProfile $studentProfile): View
    {
        $studentProfile->load('user');

        return view('professor.students.password', [
            'studentProfile' => $studentProfile,
        ]);
    }

    public function update(UpdateStudentPasswordRequest $request, StudentProfile $studentProfile): RedirectResponse
    {
        $studentProfile->user->update([
            'password' => Hash::make($request->validated('password')),
        ]);

        return redirect()
            ->route('professor.students.show', $studentProfile)
            ->with('success', 'Senha do aluno redefinida com sucesso.');
    }
}
