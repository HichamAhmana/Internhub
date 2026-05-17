<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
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
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $disk = config('filesystems.default');
            $path = $request->file('profile_photo')->store('profile_photos', $disk);

            // Securely delete old profile photo if it exists to clean storage
            if ($user->profile_photo_path) {
                \Illuminate\Support\Facades\Storage::disk($disk)->delete($user->profile_photo_path);
            }
            $user->profile_photo_path = $path;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Handle first-time setup questions (Onboarding).
     */
    public function onboard(Request $request): RedirectResponse
    {
        $request->validate([
            'phone' => 'nullable|string|max:20',
            'city' => 'required|string|max:100',
            'education' => 'nullable|string|max:255',
            'skills' => 'nullable|string|max:1000',
            'github_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $user = $request->user();
        $user->fill($request->only([
            'phone',
            'city',
            'education',
            'skills',
            'github_url',
            'linkedin_url',
        ]));

        if ($request->hasFile('profile_photo')) {
            $disk = config('filesystems.default');
            $path = $request->file('profile_photo')->store('profile_photos', $disk);
            $user->profile_photo_path = $path;
        }

        $user->has_onboarded = true;
        $user->save();

        return Redirect::route('dashboard')->with('success', 'Welcome to InternHub! Your profile setup is complete. Let\'s find your perfect role!');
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
