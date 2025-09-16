<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class MyBookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['room.roomType'])
            ->where('user_id', Auth::id())
            ->orderByDesc('check_in_date')
            ->get();

        return view('mybooking', compact('bookings'));
    }
}
