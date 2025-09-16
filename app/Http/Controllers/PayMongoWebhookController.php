<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class PayMongoWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        if (isset($payload['data']['attributes']['status']) && in_array($payload['data']['attributes']['status'], ['chargeable', 'paid'])) {

            $metadata = $payload['data']['attributes']['metadata'] ?? [];

            if (!empty($metadata['booking_id'])) {
                $booking = Booking::find($metadata['booking_id']);

                if ($booking && $booking->payment_status !== 'paid') {
                    // Update booking payment status to paid
                    $booking->payment_status = 'paid';
                    $booking->save();
                }
            }
        }

        return response()->json(['received' => true]);
    }
}
