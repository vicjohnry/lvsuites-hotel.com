<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $bookingCount = Booking::count();

        $guestCount = Booking::where('check_in_date', '<=', $today)
            ->where('check_out_date', '>=', $today)
            ->count();

        $totalRooms = Room::count();

        $bookedRoomIds = Booking::where('check_in_date', '<=', $today)
            ->where('check_out_date', '>=', $today)
            ->pluck('room_id');

        $availableRooms = Room::whereNotIn('id', $bookedRoomIds)->count();

        return view('dashboard', compact(
            'bookingCount',
            'guestCount',
            'totalRooms',
            'availableRooms'
        ));
    }
}
