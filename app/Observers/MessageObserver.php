<?php

namespace App\Observers;

use App\Models\Message;
use App\Notifications\AdminMessageNotification;

class MessageObserver
{
    public function created(Message $message): void
    {
        // فقط أرسل الإشعار إن كان المرسل هو مدير (is_admin = true)
        if ($message->sender && $message->sender->is_admin) {
            $message->receiver->notify(new AdminMessageNotification(
                'رسالة من الإدارة',
                $message->message,
                $message->ad_id,
                $message->sender_id
            ));
        }
    }
}
