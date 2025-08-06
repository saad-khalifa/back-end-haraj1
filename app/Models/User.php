<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'is_admin',
        'profile_image',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_admin' => 'boolean',
    ];

    protected $hidden = ['password', 'remember_token'];

    // الإعلانات
    public function ads()
    {
        return $this->hasMany(Ad::class);
    }

    // المفضلة
// في الموديل User
public function favorites()
{
    return $this->belongsToMany(Ad::class, 'favorites', 'user_id', 'ad_id')
                ->withPivot('created_at');
}




    // الرسائل المرسلة
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    // الرسائل المستلمة
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    // الشكاوى
    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    // المدفوعات
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    // الردود
    public function replies()
    {
        return $this->hasMany(Reply::class);
    }

    // تذاكر الدعم
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    // رسائل تواصل معنا
    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class, 'user_id');
    }

    // إشعارات Laravel الافتراضية
    public function notifications()
    {
        return $this->morphMany(\Illuminate\Notifications\DatabaseNotification::class, 'notifiable')->orderBy('created_at', 'desc');
    }
}
