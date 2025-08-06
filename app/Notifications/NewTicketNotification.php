<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewTicketNotification extends Notification
{
    use Queueable;

    protected $ticket;

    public function __construct($ticket)
    {
        $this->ticket = $ticket;
    }

    // طريقة الإرسال (تخزين في قاعدة البيانات فقط)
    public function via($notifiable)
    {
        return ['database'];
    }

    // البيانات التي تحفظ في عمود data كـ JSON
    public function toDatabase($notifiable)
    {
        return [
            'ticket_id' => $this->ticket->id,
            'subject' => $this->ticket->subject,
            'message' => 'تم إنشاء تذكرة جديدة.',
        ];
    }
}
