<?php

namespace App\Http\Controllers;

use App\Helpers\AuditLogger;
use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Controllers\SessionController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $sessionController = new SessionController();
        $sessions = $sessionController->getSessions();

        return view('profile.edit', [
            'user' => $request->user(),
            'sessions' => $sessions,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        AuditLogger::record('Updated Profile', 'Profile', 'Updated profile information (name/email)');

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Upload or change profile picture.
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $user = $request->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar = $path;
        $user->save();

        AuditLogger::record('Changed Profile Picture', 'Profile', 'Uploaded a new profile picture');

        return Redirect::route('profile.edit')->with('success', 'Profile picture updated successfully!');
    }

    /**
     * Delete the user's profile picture.
     */
    public function deleteAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->avatar = null;
            $user->save();

            AuditLogger::record('Removed Profile Picture', 'Profile', 'Deleted their profile picture');
        }

        return Redirect::route('profile.edit')->with('success', 'Profile picture removed.');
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
