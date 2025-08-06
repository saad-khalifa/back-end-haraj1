<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class AdminMessage extends Model
{
    // الحقول القابلة للتعبئة (mass assignable)
    protected $fillable = ['user_id', 'subject', 'body'];

    // علاقة الرسالة بالمستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
