<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordCreatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $user, $title, $username, $url, $entryId, $notes;

    public function __construct($user, $title, $username, $url, $entryId, $notes)
    {
        $this->user = $user;
        $this->title = $title;
        $this->username = $username;
        $this->url = $url;
        $this->entryId = $entryId;
        $this->notes = $notes;
    }

    public function build()
    {
        return $this->markdown('emails.password_created')
                    ->subject('New Password Entry Added');
    }
}
