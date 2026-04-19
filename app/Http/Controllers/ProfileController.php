<?php

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Http\Requests\ProfileUpdateRequest;
use App\Services\Auth\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'favoriteRoutes' => $request->user()->favoriteRoutes()->with(['originCity', 'destinationCity'])->latest('last_used_at')->take(6)->get(),
            'recentSearches' => $request->user()->recentSearches()->with(['originCity', 'destinationCity'])->latest('last_searched_at')->take(6)->get(),
            'recentBookings' => $request->user()->bookings()->with(['trip.company', 'trip.originCity', 'trip.destinationCity'])->latest()->take(5)->get(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request, EmailVerificationService $emailVerificationService): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->forceFill([
                'email_verified_at' => null,
                'is_active' => false,
                'status' => UserStatus::PENDING_VERIFICATION,
                'activation_completed_at' => null,
            ]);

            $user->save();
            $emailVerificationService->issueCode($user->fresh());

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('verification.code.show', ['email' => $user->email])
                ->with('status', 'Doğrulama kodu e-posta adresinize gönderildi.');
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
