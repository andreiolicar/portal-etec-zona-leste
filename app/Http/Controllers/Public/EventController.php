<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('public.events', [
            'events' => Event::query()
                ->where('is_published', true)
                ->orderBy('starts_at')
                ->get(),
        ]);
    }
}
