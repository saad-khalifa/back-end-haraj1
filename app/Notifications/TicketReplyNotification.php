<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketReplyNotification extends Notification
{
    use Queueable;

    protected $reply;

    public function __construct($reply)
    {
        $this->reply = $reply;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'ticket_id' => $this->reply->contact_message_id,
            'title' => 'رد الإدارة على تذكرتك',
            'content' => 'تم إضافة رد جديد: ' . mb_substr($this->reply->message, 0, 30) . '...',
        ];
    }
}
