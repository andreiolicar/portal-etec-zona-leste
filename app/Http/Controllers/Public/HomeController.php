<?php

namespace App\Http\Controllers\Public;

use App\Enums\GradeConcept;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Event;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            'courses' => Course::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->limit(3)
                ->get(),
            'events' => Event::query()
                ->where('is_published', true)
                ->orderBy('starts_at')
                ->limit(2)
                ->get(),
            'concepts' => GradeConcept::cases(),
        ]);
    }
}
