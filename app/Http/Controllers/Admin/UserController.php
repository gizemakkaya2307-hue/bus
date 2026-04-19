<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::query()->with('role')->latest()->paginate(20),
        ]);
    }

    public function show(User $user): View
    {
        $user->load(['role', 'bookings.trip.company']);

        return view('admin.users.show', [
            'user' => $user,
        ]);
    }
}
