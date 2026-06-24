<?php

namespace App\Http\Controllers\Professor;

use App\Enums\GradeConcept;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Professor\StoreStudentRequest;
use App\Http\Requests\Professor\UpdateStudentRequest;
use App\Http\Requests\Professor\UpdateStudentStatusRequest;
use App\Models\Course;
use App\Models\StudentProfile;
use App\Services\StudentCreator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $baseQuery = StudentProfile::query()
            ->whereHas('user', fn ($query) => $query->where('role', UserRole::Aluno->value));

        $students = (clone $baseQuery)
            ->with(['user', 'course', 'grades'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('rm', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($query) use ($search): void {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy(
                StudentProfile::query()
                    ->select('name')
                    ->from('users')
                    ->whereColumn('users.id', 'student_profiles.user_id')
                    ->limit(1)
            )
            ->paginate(10)
            ->withQueryString();

        $total = (clone $baseQuery)->count();
        $active = (clone $baseQuery)->whereHas('user', fn ($query) => $query->where('is_active', true))->count();
        $inactive = $total - $active;

        return view('professor.students.index', [
            'students' => $students,
            'search' => $search,
            'total' => $total,
            'active' => $active,
            'inactive' => $inactive,
        ]);
    }

    public function create(): View
    {
        return view('professor.students.create', [
            'courses' => Course::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StoreStudentRequest $request, StudentCreator $creator): RedirectResponse
    {
        $studentProfile = $creator->create($request->validated());

        return redirect()
            ->route('professor.students.show', $studentProfile)
            ->with('success', 'Aluno cadastrado com sucesso.');
    }

    public function show(StudentProfile $studentProfile): View
    {
        $studentProfile->load(['user', 'course', 'grades.professor']);

        return view('professor.students.show', [
            'studentProfile' => $studentProfile,
            'gradesByBimester' => $studentProfile->grades->keyBy('bimester'),
            'concepts' => GradeConcept::cases(),
            'bimesters' => [1, 2, 3, 4],
        ]);
    }

    public function edit(StudentProfile $studentProfile): View
    {
        $studentProfile->load(['user', 'course']);

        return view('professor.students.edit', [
            'studentProfile' => $studentProfile,
            'courses' => Course::query()->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateStudentRequest $request, StudentProfile $studentProfile): RedirectResponse
    {
        DB::transaction(function () use ($request, $studentProfile): void {
            $studentProfile->user->update($request->safe()->only(['name', 'email']));
            $studentProfile->update($request->safe()->only(['course_id', 'rm', 'class_name']));
        });

        return redirect()
            ->route('professor.students.show', $studentProfile)
            ->with('success', 'Dados do aluno atualizados com sucesso.');
    }

    public function updateStatus(UpdateStudentStatusRequest $request, StudentProfile $studentProfile): RedirectResponse
    {
        $studentProfile->user->update([
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('professor.students.show', $studentProfile)
            ->with('success', 'Situação da conta atualizada com sucesso.');
    }
}
