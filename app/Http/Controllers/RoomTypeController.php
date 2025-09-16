<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\RoomType;

class RoomTypeController extends Controller
{

    public function index()
    {
        $roomtypes = RoomType::all();
        return view('roomtype', compact('roomtypes'));
    }

    public function create()
    {
        return view('roomtypes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price_per_night' => 'nullable|numeric|min:0',
            'capacity' => 'nullable|integer|min:1',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imagePath = $image->store('rooms', 'public');

            $validated['image_path'] = 'storage/' . $imagePath;
        }

        RoomType::create($validated);

        return redirect()->route('roomtype')->with('success', 'Room type added successfully.');
    }

    public function edit(RoomType $roomtype)
    {
        return view('roomtypes.edit', compact('roomtype'));
    }

    public function update(Request $request, RoomType $roomtype)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
        ]);

        $roomtype->update($validated);

        return redirect()->route('roomtype')->with('success', 'Room type updated successfully.');
    }

    public function destroy(RoomType $roomtype)
    {
        $roomtype->delete();
        return redirect()->route('roomtype')->with('success', 'Room type deleted successfully.');
    }
}
