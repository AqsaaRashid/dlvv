<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SharedPasswordLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public $shareUrl;

    public function __construct($shareUrl)
    {
        $this->shareUrl = $shareUrl;
    }

    public function build()
    {
        return $this->subject('A Password has been shared with you')
                    ->view('emails.shared-link');
    }
}
