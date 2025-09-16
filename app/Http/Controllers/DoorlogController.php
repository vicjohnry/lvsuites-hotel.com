<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Doorlog;
use App\Models\Booking;
use App\Models\Room;



class DoorLogController extends Controller
{
    public function index()
    {
        $logs = DB::table('doorlogs')
            ->join('bookings', 'doorlogs.booking_id', '=', 'bookings.id')
            ->join('users', 'bookings.user_id', '=', 'users.id')
            ->join('rooms', 'bookings.room_id', '=', 'rooms.id')
            ->select(
                'rooms.room_number as room',
                DB::raw('CONCAT(users.first_name, " ", IFNULL(users.middle_name, ""), " ", users.last_name) as guest'),
                DB::raw('TIME(doorlogs.accessed_at) as time_in'),
                'doorlogs.access_type as entry',
                DB::raw('DATE(doorlogs.accessed_at) as date')
            )
            ->orderBy('doorlogs.accessed_at', 'desc')
            ->get();

        return view('doorlogs', compact('logs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id'  => 'required|exists:bookings,id',
            'access_type' => 'required|in:entry,exit',
        ]);

        DoorLog::create([
            'booking_id'  => $request->booking_id,
            'access_type' => $request->access_type,
            'accessed_at' => now(),
        ]);

        return response()->json(['message' => 'Door log recorded successfully.'], 201);
    }

    public function rfidAccess(Request $request)
    {
        Log::info('rfidAccess called', ['request' => $request->all()]);

        $validated = $request->validate([
            'room_number' => 'required',
            'access_type' => 'required|in:entry,exit',
        ]);

        $roomNumber = $validated['room_number'];
        $accessType = $validated['access_type'];

        $room = \App\Models\Room::where('room_number', $roomNumber)->first();

        if (!$room) {
            Log::warning("Room not found", ['room_number' => $roomNumber]);
            return response()->json([
                'status' => 'denied',
                'message' => 'Invalid room number.'
            ], 404);
        }

        Log::info("Room found", ['room_id' => $room->id]);

        $today = now()->toDateString();

        $booking = \App\Models\Booking::where('room_id', $room->id)
            ->whereDate('check_in_date', '<=', $today)
            ->whereDate('check_out_date', '>=', $today)
            ->first();

        if (!$booking) {
            Log::warning("No active booking for room", [
                'room_number' => $roomNumber,
                'room_id' => $room->id,
                'today' => $today
            ]);

            return response()->json([
                'status' => 'denied',
                'message' => 'No active booking for this room.'
            ], 403);
        }

        \App\Models\DoorLog::create([
            'booking_id'   => $booking->id,
            'accessed_at'  => now(),
            'access_type'  => $accessType,
        ]);

        $guestName = $booking->user->name ?? 'Guest';

        Log::info("ACCESS GRANTED", [
            'room_number' => $roomNumber,
            'booking_id' => $booking->id,
            'guest' => $guestName,
        ]);

        return response()->json([
            'status' => 'granted',
            'guest'  => $guestName,
        ]);
    }
}
