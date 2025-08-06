<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminMessageNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $content;
    protected $adId;
    protected $senderId;

    public function __construct($title, $content, $adId = null, $senderId = null)
    {
        $this->title = $title;
        $this->content = $content;
        $this->adId = $adId;
        $this->senderId = $senderId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => [
                'title' => '📩 لديك رسالة جديدة من الإدارة',
                'content' => '', // لا نريد عرض التفاصيل هنا
                'ad_id' => $this->adId,
                'sender_id' => $this->senderId,
            ]
        ];
    }
}
