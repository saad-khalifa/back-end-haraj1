<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Message extends Model
{
    protected $fillable = ['sender_id', 'receiver_id','ad_id','parent_id', 'message', 'is_read'];

    // علاقة المرسل
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // علاقة المستقبل
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
    public function parent()
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    // الردود على هذه الرسالة
    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_id');
    }
     public function ad()
    {
        return $this->belongsTo(Ad::class, 'ad_id');
    }

}
