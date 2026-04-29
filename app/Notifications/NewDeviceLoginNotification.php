<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NewDeviceLoginNotification extends Notification
{
    use Queueable;

    protected $ip;
    protected $browser;

    public function __construct($ip, $browser)
    {
        $this->ip = $ip;
        $this->browser = $browser;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Security Alert: New Device Login')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A login to your account was detected from a new device or browser.')
            ->line('IP Address: ' . $this->ip)
            ->line('Browser/Device: ' . $this->browser)
            ->line('Time: ' . now()->format('M d, Y h:i A'))
            ->line('If this was you, no action is needed.')
            ->line('If this was not you, please change your password immediately.');
    }
}