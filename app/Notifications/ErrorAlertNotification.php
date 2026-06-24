<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ErrorAlertNotification extends Notification
{
    use Queueable;

    protected $context;
    protected $count;

    public function __construct(array $context, int $count)
    {
        $this->context = $context;
        $this->count = $count;
    }

    public function via($notifiable)
    {
        return ['mail', 'log'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject("Alert: {$this->context['exception']} occurred {$this->count} times")
            ->line('An error has exceeded the configured threshold.')
            ->line('URL: ' . ($this->context['url'] ?? 'N/A'))
            ->line('Message: ' . ($this->context['message'] ?? 'N/A'))
            ->line('Occurrences: ' . $this->count)
            ->line('Response time (ms): ' . ($this->context['response_time_ms'] ?? 'N/A'))
            ->line('User: ' . ($this->context['user']['email'] ?? 'guest'))
            ->line('Check application logs for the full stack trace and payload.');

        return $mail;
    }

    public function toArray($notifiable)
    {
        return [
            'context' => $this->context,
            'count' => $this->count,
        ];
    }
}
