<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'ad_id'];

    // علاقة مع المستخدم
public function users()
{
    return $this->belongsToMany(User::class, 'favorites', 'ad_id', 'user_id')
                ->withPivot('created_at');
}


    // علاقة مع الإعلان
    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }
}
