<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OutboxMessage;
use Illuminate\View\View;

class OutboxMessageController extends Controller
{
    public function index(): View
    {
        return view('admin.outbox.index', [
            'messages' => OutboxMessage::query()->latest()->paginate(20),
        ]);
    }
}
