<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Room;
use App\Models\Booking;
use App\Models\User;
use App\Models\Payment;
use App\Mail\EwalletPaymentMail;

class GuestBookingController extends Controller
{
    // public function index()
    // {
    //     $rooms = Room::with('roomType')->get();
    //     return view('guestbooking', compact('rooms'));
    // }

    public function index()
    {
        $rooms = Room::with('roomType')->get();
        $now = Carbon::now()->toDateString(); // current date in Y-m-d format

        foreach ($rooms as $room) {
            $isBooked = Booking::where('room_id', $room->id)
                ->where('check_in_date', '<=', $now)
                ->where('check_out_date', '>', $now)
                ->exists();

            $room->is_available = !$isBooked;
        }

        return view('guestbooking', compact('rooms'));
    }

    public function store(Request $request)
    {
        Log::info('Booking store method called.', [
            'request' => $request->all(),
        ]);

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'payment_method' => 'required|in:cash,gcash',
            'gcash_reference' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $room = Room::with('roomType')->findOrFail($request->room_id);

            $checkIn = Carbon::parse($request->check_in_date);
            $checkOut = Carbon::parse($request->check_out_date);

            if ($checkOut->lessThanOrEqualTo($checkIn)) {
                return redirect()->back()->with('error', 'Check-out date must be after check-in date.');
            }

            $nights = $checkIn->diffInDays($checkOut);
            $pricePerNight = $room->roomType->price_per_night ?? 0;
            $totalPrice = $nights * $pricePerNight;

            Log::info("Calculated booking total: {$totalPrice} for {$nights} night(s) at ₱{$pricePerNight}/night");

            // Create booking
            $booking = Booking::create([
                'user_id' => $request->user_id,
                'room_id' => $request->room_id,
                'check_in_date' => $request->check_in_date,
                'check_out_date' => $request->check_out_date,
                'total_price' => $totalPrice,
            ]);

            Log::info('Booking created successfully.', ['booking_id' => $booking->id]);

            // Create payment
            $paymentData = [
                'payment_method' => $request->payment_method,
                'reference_number' => $request->payment_method === 'gcash' ? $request->gcash_reference : null,
                'amount' => $totalPrice,
                'payment_date' => now(),
            ];

            $booking->payment()->create($paymentData);
            Log::info('Payment created successfully.', $paymentData);

            // Send email if using GCash
            if ($request->payment_method === 'gcash') {
                $booking->load('user');

                if ($booking->user && $booking->user->email) {
                    Log::info('Sending EwalletPaymentMail to ' . $booking->user->email);
                    Mail::to($booking->user->email)->send(new EwalletPaymentMail($booking));
                    Log::info('EwalletPaymentMail sent successfully.');
                } else {
                    Log::error('User or email not found for booking ID: ' . $booking->id);
                }
            }

            DB::commit();
            Log::info('Booking and payment committed successfully.', ['booking_id' => $booking->id]);

            return redirect()->back()->with('success', 'Booking Successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error storing booking and payment: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while creating booking and payment.');
        }
    }
}
