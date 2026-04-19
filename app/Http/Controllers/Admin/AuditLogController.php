<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(): View
    {
        return view('admin.audits.index', [
            'audits' => AuditLog::query()
                ->with('actorUser')
                ->latest()
                ->paginate(20),
        ]);
    }
}
