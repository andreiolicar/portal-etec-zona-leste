<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::bind('studentProfile', function (string $value): StudentProfile {
            return StudentProfile::query()
                ->with('user')
                ->whereKey($value)
                ->whereHas('user', fn ($query) => $query->where('role', UserRole::Aluno->value))
                ->firstOrFail();
        });
    }
}
