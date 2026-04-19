<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->with('role');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        }

        $users = $query->latest()->paginate(20)->appends($request->query());

        return view('admin.users.index', compact('users', 'request'));
    }

    public function show(User $user): View
    {
        $user->load(['role', 'bookings.trip.company']);

        return view('admin.users.show', [
            'user' => $user,
        ]);
    }
}
