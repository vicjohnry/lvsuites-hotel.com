<?php

namespace App\Http\Controllers;

use App\Models\UserLoginLog;
use Illuminate\Http\Request;

class UserLoginLogController extends Controller
{
    /**
     * Display the user login logs.
     *
     * @return \Illuminate\View\View
     */
    public function userLogs()
    {
        $user_login_logs = UserLoginLog::with('user')->get();

        return view('userlogs', compact('user_login_logs'));
    }
}
