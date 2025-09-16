<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomResetPassword extends Notification
{
    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
        ->subject('🔒 Password Reset Request')
        ->greeting('Hello!')
        ->line('We received a request to reset the password for your account.')
        ->action('Reset Password', $url)
        ->line('This link is valid for 60 minutes only.')
        ->line('If you did not request a password reset, no further action is required.')
        ->salutation('Thank you, BCS DocuSys');
    }
}
