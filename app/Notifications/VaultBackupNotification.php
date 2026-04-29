<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class VaultBackupNotification extends Notification
{
    use Queueable;

    protected $type;
    protected $ip;

    public function __construct($type, $ip)
    {
        $this->type = $type;
        $this->ip = $ip;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Security Alert: Vault ' . $this->type . ' Performed')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('A vault ' . strtolower($this->type) . ' was performed on your account.')
            ->line('Type: ' . $this->type)
            ->line('IP Address: ' . $this->ip)
            ->line('Time: ' . now()->format('M d, Y h:i A'))
            ->line('If this was you, no action is needed.')
            ->line('If this was not you, please change your password immediately.');
    }
}