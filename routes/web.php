<?php

use App\Http\Controllers\Aluno\DashboardController as AlunoDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Professor\ContactMessageController;
use App\Http\Controllers\Professor\StudentController;
use App\Http\Controllers\Professor\StudentGradeController;
use App\Http\Controllers\Professor\StudentPasswordController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\CourseController;
use App\Http\Controllers\Public\EventController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/cursos', [CourseController::class, 'index'])->name('courses.index');
Route::get('/eventos', [EventController::class, 'index'])->name('events.index');
Route::get('/formulario', [ContactController::class, 'create'])->name('contact.create');
Route::post('/formulario', [ContactController::class, 'store'])->name('contact.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'active'])
    ->name('dashboard');

Route::middleware(['auth', 'active', 'role:professor'])
    ->prefix('professor')
    ->name('professor.')
    ->group(function () {
        Route::get('/', [StudentController::class, 'index'])->name('dashboard');
        Route::get('/alunos', [StudentController::class, 'index'])->name('students.index');
        Route::get('/alunos/criar', [StudentController::class, 'create'])->name('students.create');
        Route::post('/alunos', [StudentController::class, 'store'])->name('students.store');
        Route::get('/alunos/{studentProfile}', [StudentController::class, 'show'])->name('students.show');
        Route::get('/alunos/{studentProfile}/editar', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/alunos/{studentProfile}', [StudentController::class, 'update'])->name('students.update');
        Route::get('/alunos/{studentProfile}/senha', [StudentPasswordController::class, 'edit'])->name('students.password.edit');
        Route::put('/alunos/{studentProfile}/senha', [StudentPasswordController::class, 'update'])->name('students.password.update');
        Route::patch('/alunos/{studentProfile}/situacao', [StudentController::class, 'updateStatus'])->name('students.status.update');
        Route::put('/alunos/{studentProfile}/notas/{bimester}', [StudentGradeController::class, 'store'])->name('students.grades.store');
        Route::get('/mensagens', [ContactMessageController::class, 'index'])->name('contact-messages.index');
    });

Route::middleware(['auth', 'active', 'role:aluno'])
    ->prefix('aluno')
    ->name('aluno.')
    ->group(function () {
        Route::get('/', AlunoDashboardController::class)->name('dashboard');
    });

require __DIR__.'/auth.php';

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
