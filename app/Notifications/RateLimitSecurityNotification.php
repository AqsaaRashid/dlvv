<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class RateLimitSecurityNotification extends Notification
{
    use Queueable;

    protected $action;
    protected $ip;

    public function __construct($action, $ip)
    {
        $this->action = $action;
        $this->ip = $ip;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Security Alert: Too Many Attempts')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Too many failed attempts were detected on your account.')
            ->line('Action: ' . $this->action)
            ->line('IP Address: ' . $this->ip)
            ->line('Time: ' . now()->format('M d, Y h:i A'))
            ->line('For security, the action was temporarily blocked.')
            ->line('If this was not you, please change your password immediately.');
    }
}