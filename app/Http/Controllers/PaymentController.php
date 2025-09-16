<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;


class PaymentController extends Controller
{

    public function index()
    {
        $payments = Payment::with('booking.user')->paginate(10);
        $bookings = Booking::with('user')->get();
        return view('payment', compact('payments', 'bookings'));
    }

    // public function index()
    // {
    //     // Only pending GCash payments
    //     $payments = Payment::with('booking.room')
    //         ->where('payment_method', 'gcash')
    //         ->where('payment_status', 'Pending')
    //         ->get();

    //     return view('admin.payments.index', compact('payments'));
    // }

    public function confirm(Payment $payment)
    {
        // Confirm the payment
        $payment->update([
            'payment_status' => 'Paid',
            'payment_date' => now(),
        ]);

        // Update room status
        $payment->booking->room->update(['status' => 'Not Available']);

        return redirect()->route('admin.payments.index')->with('success', 'Payment confirmed and room marked as Not Available.');
    }


    public function create()
    {
        $bookings = Booking::all();
        return view('payments.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:255',
            'remarks' => 'nullable|string|max:255',

        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')->with('success', 'Payment created successfully.');
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|in:Cash,Gcash',
            'reference_number' => 'nullable|string|max:100',
            'payment_status' => 'required|string|in:Pending,Paid,Cancelled',
            'remarks' => 'nullable|string|max:255',
        ]);

        $payment->update([
            'booking_id' => $request->booking_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'reference_number' => $request->reference_number,
            'payment_status' => $request->payment_status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->back()->with('success', 'Payment updated successfully!');
    }


    public function receipt($id)
    {
        $payment = Payment::with(['booking.user', 'booking.room.roomType'])->findOrFail($id);

        return view('payments.receipt', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        DB::beginTransaction();

        try {
            if ($payment->payment) {
                $payment->payment->delete();
            }

            $payment->delete();

            DB::commit();

            return redirect()->back()->with('success', 'Payment deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting payment: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while deleting booking and payment.');
        }
    }
}
