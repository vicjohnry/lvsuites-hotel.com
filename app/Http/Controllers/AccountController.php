<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

use Illuminate\Http\Request;

class AccountController extends Controller
{

    // public function index()
    // {
    //     return view('dashboard');
    // }

    // public function showAccount()
    // {
    //     $userCount = User::count();

    //     return view('dashboard', compact('userCount'));
    // }

    // public function dashboard()
    // {
    //     $bookingCount = Booking::count();

    //     $guestCount = User::whereHas('role', function ($query) {
    //         $query->where('role_name', 'guest');
    //     })->count();

    //     $totalRooms = Room::count();
    //     $availableRooms = Room::where('status', 'Available')->count();

    //     return view('dashboard', compact('bookingCount', 'guestCount', 'availableRooms', 'totalRooms'));
    // }
    public function dashboard()
    {
        $today = Carbon::today();

        $bookingCount = Booking::where('check_out_date', '>=', $today)->count();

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
