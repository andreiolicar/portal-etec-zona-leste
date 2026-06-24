<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('public.courses', [
            'courses' => Course::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }
}
