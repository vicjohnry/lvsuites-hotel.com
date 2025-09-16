<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Role;

class StaffController extends Controller
{

    public function staff()

    {
        $users = User::with('role')
            ->whereHas('role', function ($query) {
                $query->where('role_name', 'staff');
                // $query->whereIn('role_name', ['guest', 'admin', 'staff']);
            })
            ->get();

        return view('staff', compact('users'));
    }
}
