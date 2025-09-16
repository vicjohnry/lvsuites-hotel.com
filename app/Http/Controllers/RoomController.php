<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Room;
use App\Models\Hotel;
use App\Models\RoomType;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RoomController extends Controller
{

    public function index()
    {
        // $rooms = Room::with(['hotel', 'roomType', 'bookings'])->get();
        $today = Carbon::today();

        $rooms = Room::with(['hotel', 'roomType', 'bookings' => function ($query) use ($today) {
            $query->where('check_in_date', '<=', $today)
                ->where('check_out_date', '>=', $today);
        }])->get();


        $hotels = Hotel::all();
        $roomTypes = RoomType::all();

        return view('room', compact('rooms', 'hotels', 'roomTypes'));
    }

    public function create()
    {
        $hotels = Hotel::all();
        $roomTypes = RoomType::all();
        return view('rooms.create', compact('hotels', 'roomTypes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'hotel_id' => 'required|exists:hotels,id',
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:10|unique:rooms,room_number',
            'status' => 'required|in:available,booked,maintenance',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('showAddRoomModal', true);
        }

        Room::create($validator->validated());

        return redirect()->back()->with('success', 'Room added successfully.');
    }


    public function edit(Room $room)
    {
        $hotels = Hotel::all();
        $roomTypes = RoomType::all();
        return view('rooms.edit', compact('room', 'hotels', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        Log::info('RoomController@update - Updating room', ['room_id' => $room->id]);

        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:10',
            'status' => 'required|string|max:20',
        ]);

        $room->update($request->all());

        Log::info('RoomController@update - Update successful', ['room_id' => $room->id]);

        return redirect()->back()->with('success', 'Room added successfully.');
    }

    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->back()->with('success', 'Room deleted successfully.');
    }
}
