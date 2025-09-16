<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GcashPaymentLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $checkoutUrl;

    public function __construct(Booking $booking, $checkoutUrl)
    {
        $this->booking = $booking;
        $this->checkoutUrl = $checkoutUrl;
    }

    public function build()
    {
        return $this->subject('Complete Your Booking Payment')
            ->view('emails.gcash_payment_link')
            ->with([
                'booking' => $this->booking,
                'checkoutUrl' => $this->checkoutUrl,
            ]);
    }
}
