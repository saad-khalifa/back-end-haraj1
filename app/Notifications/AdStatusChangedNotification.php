<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdStatusChangedNotification extends Notification
{
    use Queueable;

    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
        'title' => $this->data['title'] ?? 'إشعار جديد',
        'content' => $this->data['content'] ?? '',
        'ad_id' => $this->data['ad_id'] ?? null,
        'ad_status' => $this->data['ad_status'] ?? null,
    ];

        
    }
}
