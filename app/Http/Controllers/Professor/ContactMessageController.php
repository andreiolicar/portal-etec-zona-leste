<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        return view('professor.contact-messages.index', [
            'messages' => ContactMessage::query()
                ->latest()
                ->paginate(10),
        ]);
    }
}
