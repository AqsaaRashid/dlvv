<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PasswordRevealedNotification extends Notification
{
    use Queueable;

    protected $entryTitle;
    protected $ip;

    public function __construct($entryTitle, $ip)
    {
        $this->entryTitle = $entryTitle;
        $this->ip = $ip;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Security Alert: Password Revealed')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A saved password was revealed from your vault.')
            ->line('Entry: ' . $this->entryTitle)
            ->line('IP Address: ' . $this->ip)
            ->line('Time: ' . now()->format('M d, Y h:i A'))
            ->line('If this was you, no action is needed.')
            ->line('If this was not you, please change your account password immediately.');
    }
}