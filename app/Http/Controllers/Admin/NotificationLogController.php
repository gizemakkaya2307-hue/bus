<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use Illuminate\View\View;

class NotificationLogController extends Controller
{
    public function index(): View
    {
        return view('admin.notifications.index', [
            'notifications' => NotificationLog::query()
                ->with('user')
                ->latest()
                ->paginate(20),
        ]);
    }
}
