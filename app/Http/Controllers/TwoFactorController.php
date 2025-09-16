<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TwoFactorController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $code = rand(100000, 999999);
        $user->two_factor_code = $code;
        $user->save();

     Mail::raw("You're attempting to log in to your account.\n\nPlease use the following code to complete your sign-in process:\n\nTwo-Factor Code: $code", function ($message) use ($user) {
     $message->to($user->email)->subject('Your Two-Factor Authentication Code');
     });

        return view('auth.two-factor');
    }

    public function verify(Request $request)
    {
        $request->validate([
           'code' => 'required|integer',
        ]);
        $user = auth()->user();

        if ($request->code == $user->two_factor_code){
            session(['two_factor_authenticated' => true]);
            return redirect()->intended('/account');
        }
        return redirect()->route('two-factor.index')->withErrors(['code' => 'The provided code is incorrect. ']);
    }
}
