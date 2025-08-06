<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use App\Models\City;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // جلب أحدث 10 إعلانات مع بيانات التصنيف، المدينة، والمستخدم
    public function latestAds()
    {
        $ads = Ad::with(['category', 'city', 'user'])
            ->latest()  // ترتيب حسب تاريخ الإنشاء تنازلياً
            ->limit(10)
            ->get();

        return response()->json($ads);
    }

    // جلب جميع التصنيفات
    public function categories()
    {
        $categories = Category::all();
        return response()->json($categories);
    }

    // جلب جميع المدن
    public function cities()
    {
        $cities = City::all();
        return response()->json($cities);
    }

    // جلب الإعلانات المميزة (Featured) - محدودة بـ 10
    public function featuredAds()
    {
        $ads = Ad::with(['category', 'city', 'user'])
            ->where('is_featured', true)
            ->limit(10)
            ->get();

        return response()->json($ads);
    }
}
