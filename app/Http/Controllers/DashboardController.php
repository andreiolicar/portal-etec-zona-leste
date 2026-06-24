<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class DashboardController extends Controller
{
    public function index(Request $request): RedirectResponse|Response
    {
        $user = $request->user();

        if ($user->isProfessor()) {
            return redirect()->route('professor.dashboard');
        }

        if ($user->isAluno()) {
            return redirect()->route('aluno.dashboard');
        }

        abort(403);
    }

    public function professor(): View
    {
        return view('dashboards.professor');
    }

    public function aluno(): View
    {
        return view('dashboards.aluno');
    }
}
