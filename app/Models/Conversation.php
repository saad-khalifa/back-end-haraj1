<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $table = 'complaints';

    protected $fillable = [
        'user_id',
        'ad_id',
        'content',
        'status',
    ];

    // علاقة الشكوى بالمستخدم الذي قدمها
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // علاقة الشكوى بالإعلان الذي تقدم بشأنه
    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
}
