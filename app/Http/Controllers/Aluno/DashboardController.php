<?php

namespace App\Http\Controllers\Aluno;

use App\Enums\GradeConcept;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $studentProfile = $request->user()
            ->studentProfile()
            ->with(['course', 'grades'])
            ->first();

        return view('aluno.dashboard', [
            'studentProfile' => $studentProfile,
            'gradesByBimester' => $studentProfile?->grades->keyBy('bimester') ?? collect(),
            'concepts' => GradeConcept::cases(),
            'bimesters' => [1, 2, 3, 4],
        ]);
    }
}
