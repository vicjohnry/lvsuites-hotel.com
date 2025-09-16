<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class UserController extends Controller
{

    // public function index()
    // {
    //     $users = User::all();
    //     return view('user', compact('users'));
    // }

    public function profile()

    {
        $users = User::with('role')
            ->whereHas('role', function ($query) {
                $query->where('role_name', 'guest');
                // $query->whereIn('role_name', ['guest', 'admin', 'staff']);
            })
            ->get();

        return view('user', ['users' => $users]);
    }

    public function create()

    {
        return view('user.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|string',
        ]);

        $plainPassword = $request->password;

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        Role::create([
            'user_id' => $user->id,
            'role_name' => 'guest',
        ]);

        $message = "Welcome to Lvsuites – Your Account Details\n\n";
        $message .= "An account has been created for you. Please find your login details below:\n\n";
        $message .= "Login Email: {$user->email}\n";
        $message .= "Password: {$plainPassword}";

        Mail::raw($message, function ($msg) use ($user) {
            $msg->to($user->email)
                ->subject('Welcome to Lvsuites – Your Account Details');
        });

        return redirect()->back()->with('success', 'Guest added successfully and login details sent via email.');
    }

    public function update(Request $request, $id)
    {
        Log::info("Starting user update for user ID: $id");

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|in:admin,staff,guest',
        ]);

        $user = User::findOrFail($id);

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;

        $passwordWasChanged = false;

        if ($request->filled('password')) {
            Log::info("Password change detected for user ID: $id");
            $user->password = Hash::make($request->password);
            $passwordWasChanged = true;
            $plainPassword = $request->password;
        }

        $user->save();
        Log::info("User updated and saved successfully: {$user->email}");

        $role = Role::where('user_id', $id)->first();
        if ($role) {
            $role->role_name = $request->role;
            $role->save();
            Log::info("Role updated for user ID: $id to {$request->role}");
        }

        if ($passwordWasChanged) {
            Log::info("Preparing to send password update email to: {$user->email}");
            try {
                $message = "Hello {$user->first_name},\n\n";
                $message .= "Your account credentials on BCS DocuSys have been updated.\n\n";
                $message .= "Login Email: {$user->email}\n";
                $message .= "New Password: {$plainPassword}\n\n";
                $message .= "If you did not request this change, please contact support immediately.";

                Mail::raw($message, function ($msg) use ($user) {
                    $msg->to($user->email)
                        ->subject('Your Lvsuites Account Password Was Updated');
                });

                Log::info("Password update email sent successfully to {$user->email}");
            } catch (\Exception $e) {
                Log::error("Failed to send password update email: " . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'User updated successfully.');
    }


    public function destroy($id)
    {
        if (Auth::id() == $id) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
