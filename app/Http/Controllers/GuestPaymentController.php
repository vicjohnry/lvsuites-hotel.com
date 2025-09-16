<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Payment;

class GuestPaymentController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $payments = Payment::whereHas('booking', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->paginate(10);

        return view('guestpayment', compact('payments'));
    }
}
