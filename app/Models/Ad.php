<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Ad extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'title', 'description', 'price', 'category_id', 'city_id', 'user_id', 'status', 'rejection_reason'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    // العلاقة مع AdImage
public function images()
{
    return $this->hasMany(AdImage::class);
}



    // إضافة علاقة favorites بين الإعلانات والمستخدمين عبر الجدول الوسيط
   public function users()
{
    return $this->belongsToMany(User::class, 'favorites', 'ad_id', 'user_id');
}
}
