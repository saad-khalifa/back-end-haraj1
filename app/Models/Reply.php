<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reply extends Model
{
    protected $fillable = ['contact_message_id', 'user_id', 'message'];
protected $table = 'contact_replies';
    public function contactMessage()
    {
        return $this->belongsTo(ContactMessage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
     public function ticket()
{
    return $this->belongsTo(Ticket::class, 'contact_message_id');
}
}
