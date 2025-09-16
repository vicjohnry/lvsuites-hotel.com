<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use App\Mail\GcashPaymentLinkMail;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Payment;
use GuzzleHttp\Client;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use App\Mail\EwalletPaymentMail;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Builder\BuilderInterface;
use Endroid\QrCode\Builder\BuilderRegistryInterface;
use Endroid\QrCode\Builder\BuilderFactoryInterface;
use Endroid\QrCode\Builder\BuilderFactory;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Label\Font\NotoSans;

class BookingController extends Controller
{

    public function index()
    {
        $bookings = Booking::with(['user', 'room'])->get();
        $users = User::all();
        $rooms = Room::all();
        return view('booking', compact('bookings', 'users', 'rooms'));
    }

    public function store(Request $request)
    {
        Log::info('Booking store method called.', [
            'request' => $request->all(),
        ]);

        $request->validate([
            'user_id' => 'required|exists:users,id',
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
                Log::error('Invalid date range.', ['check_in' => $checkIn, 'check_out' => $checkOut]);
                return redirect()->back()->with('error', 'Check-out date must be after check-in date.');
            }

            $nights = $checkIn->diffInDays($checkOut);
            $pricePerNight = $room->roomType->price_per_night ?? 0;
            $totalPrice = $nights * $pricePerNight;

            Log::info("Calculated booking total: ₱{$totalPrice} for {$nights} night(s) at ₱{$pricePerNight}/night");

            $booking = Booking::create([
                'user_id' => $request->user_id,
                'room_id' => $request->room_id,
                'check_in_date' => $request->check_in_date,
                'check_out_date' => $request->check_out_date,
                'total_price' => $totalPrice,
            ]);

            Log::info('Booking created.', ['booking_id' => $booking->id, 'user_id' => $booking->user_id]);

            $paymentData = [
                'payment_method' => $request->payment_method,
                'reference_number' => $request->payment_method === 'gcash' ? $request->gcash_reference : null,
                'amount' => $totalPrice,
                'payment_date' => now(),
            ];

            $booking->payment()->create($paymentData);
            Log::info('Payment created successfully.', $paymentData);

            if ($request->payment_method === 'gcash') {
                $booking->load('user');

                if ($booking->user && $booking->user->email) {
                    Log::info('Sending EwalletPaymentMail to:', ['email' => $booking->user->email]);
                    Mail::to($booking->user->email)->send(new EwalletPaymentMail($booking));
                    Log::info('EwalletPaymentMail sent.');
                } else {
                    Log::warning('User email not found for booking.', ['booking_id' => $booking->id]);
                }
            }

            DB::commit();
            Log::info('Transaction committed.', ['booking_id' => $booking->id]);

            return redirect()->back()->with('success', 'Booking and payment successfully created!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking store error:', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'An error occurred while creating booking and payment.');
        }
    }

    public function update(Request $request, Booking $booking)
    {
        Log::info('Booking update method called.', [
            'request' => $request->all(),
            'booking_id' => $booking->id
        ]);

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'payment_method' => 'required|in:cash,gcash',
        ]);

        DB::beginTransaction();

        try {
            $room = Room::with('roomType')->findOrFail($request->room_id);
            $checkIn = Carbon::parse($request->check_in_date);
            $checkOut = Carbon::parse($request->check_out_date);

            if ($checkOut->lessThanOrEqualTo($checkIn)) {
                Log::error('Invalid date range on update.', ['check_in' => $checkIn, 'check_out' => $checkOut]);
                return redirect()->back()->with('error', 'Check-out date must be after check-in date.');
            }

            $nights = $checkIn->diffInDays($checkOut);
            $pricePerNight = $room->roomType->price_per_night ?? 0;
            $totalPrice = $nights * $pricePerNight;

            Log::info("Calculated updated booking total: ₱{$totalPrice} for {$nights} night(s) at ₱{$pricePerNight}/night");

            $booking->update([
                'room_id' => $request->room_id,
                'check_in_date' => $request->check_in_date,
                'check_out_date' => $request->check_out_date,
                'total_price' => $totalPrice,
            ]);

            $paymentData = [
                'payment_method' => $request->payment_method,
                'reference_number' => $request->payment_method === 'gcash' ? $request->gcash_reference : null,
                'payment_status' => strtolower($request->payment_status),
                'amount' => $totalPrice,
                'payment_date' => now(),
            ];

            if ($booking->payment) {
                $booking->payment->update($paymentData);
                Log::info('Payment updated.', $paymentData);
            } else {
                $booking->payment()->create($paymentData);
                Log::info('Payment created during update.', $paymentData);
            }

            if ($request->payment_method === 'gcash') {
                $booking->load('user');

                if ($booking->user && $booking->user->email) {
                    Log::info('Sending EwalletPaymentMail during update.', ['email' => $booking->user->email]);
                    Mail::to($booking->user->email)->send(new EwalletPaymentMail($booking));
                    Log::info('EwalletPaymentMail sent (update).');
                } else {
                    Log::warning('User email not found during booking update.', ['booking_id' => $booking->id]);
                }
            }

            DB::commit();
            Log::info('Booking update transaction committed.', ['booking_id' => $booking->id]);

            return redirect()->back()->with('success', 'Booking and payment successfully updated!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating booking and payment:', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'An error occurred while updating booking and payment.');
        }
    }

    public function destroy(Booking $booking)
    {
        DB::beginTransaction();

        try {
            if ($booking->payment) {
                $booking->payment->delete();
            }

            $booking->delete();

            DB::commit();

            return redirect()->back()->with('success', 'Booking deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting booking and payment: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while deleting booking and payment.');
        }
    }
}
