<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    protected $title;
    protected $content;
    protected $adId;
    protected $senderId;

    /**
     * إنشاء إشعار جديد.
     *
     * @param array $data يجب أن يحتوي على: title, content, ad_id, sender_id
     */
    public function __construct(array $data)
    {
        $this->title = $data['title'] ?? 'رسالة جديدة';
        $this->content = $data['content'] ?? '';
        $this->adId = $data['ad_id'] ?? null;
        $this->senderId = $data['sender_id'] ?? null;
    }

    /**
     * القنوات المستخدمة للإشعار.
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * البيانات المخزنة في قاعدة البيانات (notifications table)
     */
public function toDatabase($notifiable)
{
    return [
        'title'   => $this->title,
        'content' => $this->content,
        'ad_id'   => $this->adId,
        'sender_id' => $this->senderId,
    ];
}
public function toArray($notifiable)
{
    return [
        'title' => $this->title,
        'content' => $this->content,
        'ad_id' => $this->adId,
        'sender_id' => $this->senderId,
    ];
}

}
