<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\UserLoginLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        // Attempt to authenticate the user
        Log::info('Attempting login for email: ' . $request->input('email'));

        if (Auth::attempt($request->only('email', 'password'))) {
            // Regenerate the session to prevent session fixation
            $request->session()->regenerate();

            $user = Auth::user();

            UserLoginLog::create([
                'user_id' => $user->id,
                'login_time' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);

            Log::info('User logged in successfully', [
                'user_id' => $user->id,
                'email' => $user->email,
                '2fa_enabled' => $user->two_factor_enabled,
            ]);

            // Check if 2FA is enabled
            if ($user->two_factor_enabled) {
                Log::info('User has 2FA enabled, redirecting to 2FA challenge');
                return redirect()->route('two-factor.index');

            }


            Log::info('Redirecting user to account');
            // return redirect()->intended(route('account', absolute: false))
            //      ->with('success', 'Login successful!');

            return redirect()->route('account')->with('success', 'Login successful!');

        }

        // Log failed login attempt
        Log::warning('Failed login attempt', [
            'email' => $request->input('email'),
            'ip' => $request->ip(),
        ]);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {

        if (Auth::check()) {
            UserLoginLog::create([
                'user_id' => Auth::id(),
                'login_time' => now(),
                'logout_time' => now(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'status' => 'success',
            ]);
        }

        // Logout the user
        Auth::guard('web')->logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate the CSRF token for security purposes
        $request->session()->regenerateToken();

        // Redirect to the home page or a desired route
        return redirect('/');
    }

}

