<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ad;  // تأكد من اسم الموديل الصحيح حسب مشروعك
use Illuminate\Http\Request;

class LatestAdsController extends Controller
{
    // دالة لجلب أحدث 10 إعلانات
    public function index()
    {
        // جلب آخر 10 إعلانات بترتيب زمني تنازلي (الأحدث أولاً)
        $ads = Ad::latest()->take(10)->get();

        // إضافة رابط كامل للصورة لكل إعلان (إذا الصورة موجودة)
        $ads->transform(function ($ad) {
            $ad->image_url = $ad->image ? asset('storage/' . $ad->image) : null;
            return $ad;
        });

        // إعادة الإعلانات مع رابط الصورة في JSON
        return response()->json($ads);
    }
}
