<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ad;
use App\Http\Requests\StoreAdRequest;
use App\Http\Requests\UpdateAdRequest;

class AdController extends Controller
{
    // عرض جميع الإعلانات
    public function index()
    {
        $ads = Ad::with(['city', 'category', 'user'])->latest()->get();
        return response()->json($ads);
    }

    // عرض إعلان معين
    public function show($id)
    {
        $ad = Ad::with(['city', 'category', 'user'])->findOrFail($id);
        return response()->json($ad);
    }

    // إنشاء إعلان جديد
    public function store(Request $request)
    {
        $ad = Ad::create([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'city_id' => $request->city_id,
            'category_id' => $request->category_id,
            'user_id' => $request->user_id ?? 1, // مؤقتًا أي مستخدم
            'image_url' => $request->image_url ?? null,
        ]);

        return response()->json(['message' => 'تم إنشاء الإعلان بنجاح', 'ad' => $ad]);
    }

    // تعديل إعلان
    public function update(Request $request, $id)
    {
        $ad = Ad::findOrFail($id);
        $ad->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'city_id' => $request->city_id,
            'category_id' => $request->category_id,
            'image_url' => $request->image_url ?? $ad->image_url,
        ]);

        return response()->json(['message' => 'تم تحديث الإعلان بنجاح', 'ad' => $ad]);
    }

    // حذف إعلان
    public function destroy($id)
    {
        $ad = Ad::findOrFail($id);
        $ad->delete();
        return response()->json(['message' => 'تم حذف الإعلان بنجاح']);
    }

    // عرض أحدث الإعلانات (10 إعلانات فقط)
    public function latest()
    {
        $ads = Ad::with(['city', 'category', 'user'])
                 ->latest()
                 ->take(10)
                 ->get();

        return response()->json($ads);
    }
}
