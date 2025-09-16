<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\ProfilePicture;

class ProfileController extends Controller
{

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function showProfile()
    {
        $user = Auth::user();

        return view('profile', compact('user'));
    }


    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg|max:9048',
        ]);

        try {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');

            $profilePicture = ProfilePicture::where('user_id', Auth::id())->first();

            if ($profilePicture) {
                Storage::disk('public')->delete($profilePicture->file_path);
                $profilePicture->update(['file_path' => $path]);
            } else {
                ProfilePicture::create([
                    'user_id' => Auth::id(),
                    'file_path' => $path,
                ]);
            }

            return back()->with('success', 'Profile picture updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to upload profile picture.');
        }
    }


    public function resetProfilePicture()
    {
        Log::info('Resetting profile picture', ['user_id' => Auth::id()]);

        try {
            $profilePicture = ProfilePicture::where('user_id', Auth::id())->first();

            if ($profilePicture) {
                Log::info('Deleting current profile picture', ['file_path' => $profilePicture->file_path]);

                Storage::disk('public')->delete($profilePicture->file_path);
                $profilePicture->delete();
                Log::info('Profile picture reset successfully');
            }

            return redirect()->route('profile.edit')->with('success', 'Profile picture updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error resetting profile picture', [
                'user_id' => Auth::id(),
                'error_message' => $e->getMessage(),
            ]);
            return redirect()->back()->with('error', 'Failed to reset profile picture.');
        }
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact_no' => 'required|string|min:10|max:15',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'sex' => 'required|in:Male,Female,Other',

        ]);

        $user->update([
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'],
            'last_name' => $validated['last_name'],
            'contact_no' => $validated['contact_no'],
            'email' => $validated['email'],
            'sex' => $validated['sex'],

        ]);

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully!');
    }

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
