<?php

// app/Notifications/ContactMessageReplied.php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ContactMessageReplied extends Notification
{
    use Queueable;

    public string $message;
    public int $ticketId;

    public function __construct($message, $ticketId)
    {
        $this->message = $message;
        $this->ticketId = $ticketId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->message,
            'ticket_id' => $this->ticketId,
        ];
    }
}
