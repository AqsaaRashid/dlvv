<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordExpiryNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $expiredPasswords;

    public function __construct($expiredPasswords)
    {
        $this->expiredPasswords = $expiredPasswords;
    }

    public function build()
    {
        return $this->subject('Your Passwords Need Updating')
                    ->view('emails.password-expiry-notification');
    }
}
