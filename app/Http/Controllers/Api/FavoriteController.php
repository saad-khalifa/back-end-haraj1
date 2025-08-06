<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ad;

class FavoriteController extends Controller
{
    // ✅ عرض كل إعلانات المفضلة للمستخدم
public function index(Request $request)
{
    $user = $request->user();

        $favorites = $user->favorites()->with(['images', 'city', 'category', 'user'])->get();


        return response()->json($favorites);
}


    // ✅ إضافة إعلان إلى المفضلة
    public function store(Request $request, $adId)
    {
        $user = $request->user();

        if (!$user->favorites()->where('ad_id', $adId)->exists()) {
            $user->favorites()->attach($adId);
        }

        return response()->json(['message' => 'تمت الإضافة إلى المفضلة']);
    }

    // ✅ إزالة إعلان من المفضلة
    public function destroy(Request $request, $adId)
    {
        $user = $request->user();
        $user->favorites()->detach($adId);

        return response()->json(['message' => 'تمت الإزالة من المفضلة']);
    }

    // ✅ التحقق إن كان الإعلان مضافًا إلى المفضلة
    public function check(Request $request, $adId)
    {
        $user = $request->user();

        $isFavorite = $user->favorites()->where('ad_id', $adId)->exists();

        return response()->json([
            'is_favorite' => $isFavorite,
        ]);
    }

    // ✅ تبديل حالة المفضلة (إضافة أو إزالة)
    public function toggle(Request $request, $adId)
    {
        $user = $request->user();

        if ($user->favorites()->where('ad_id', $adId)->exists()) {
            $user->favorites()->detach($adId);
            return response()->json(['message' => 'تمت الإزالة من المفضلة']);
        } else {
            $user->favorites()->attach($adId);
            return response()->json(['message' => 'تمت الإضافة إلى المفضلة']);
        }
    }
}
