<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'active'])
    ->name('dashboard');

Route::middleware(['auth', 'active', 'role:professor'])
    ->prefix('professor')
    ->name('professor.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'professor'])->name('dashboard');
    });

Route::middleware(['auth', 'active', 'role:aluno'])
    ->prefix('aluno')
    ->name('aluno.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'aluno'])->name('dashboard');
    });

require __DIR__.'/auth.php';

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
