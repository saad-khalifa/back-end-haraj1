<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use App\Models\Category;
use App\Models\City;

class HomeController extends Controller
{
    // جلب أحدث 10 إعلانات مع تصنيفاتها ومدنها
    public function latestAds()
    {
        $ads = Ad::with(['category', 'city'])
            ->latest()
            ->take(10)
            ->get();

        return response()->json($ads);
    }

    // جلب جميع التصنيفات
    public function categories()
    {
        return response()->json(Category::all());
    }

    // جلب جميع المدن
    public function cities()
    {
        return response()->json(City::all());
    }

    // جلب أحدث 10 إعلانات مميزة
    public function featuredAds()
    {
        $ads = Ad::with(['category', 'city'])
                ->where('is_featured', true)
                ->latest()
                ->take(10)
                ->get();

        return response()->json($ads);
    }
}
