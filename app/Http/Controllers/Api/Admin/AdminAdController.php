<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminAdController extends Controller
{
    // عرض كل الإعلانات مع العلاقات
    public function index()
{
    if (!auth()->user()->is_admin) {
        return response()->json(['message' => 'غير مصرح'], 403);
    }


    $ads = Ad::with(['user', 'category', 'city'])->latest()->paginate(20);
    return response()->json($ads);
}


    // تحديث حالة الإعلان: approved أو rejected
    public function updateStatus(Request $request, $id)
{
    $ad = Ad::find($id);

    if (!$ad) {
        return response()->json(['message' => 'الإعلان غير موجود'], 404);
    }

    $validated = $request->validate([
        'status' => 'required|in:approved,rejected',
        'rejection_reason' => 'nullable|string|max:1000',
    ]);

    $ad->status = $validated['status'];

    if ($ad->status === 'rejected') {
        // إذا لم يرسل سبب رفض نضع سبب افتراضي
        $ad->rejection_reason = $validated['rejection_reason'] ?? 'تم رفض الإعلان بدون سبب محدد';
    } else {
        $ad->rejection_reason = null; // نحذف سبب الرفض إذا تمت الموافقة
    }

    $ad->save();

    return response()->json([
        'message' => 'تم تحديث حالة الإعلان بنجاح',
        'status' => $ad->status,
        'rejection_reason' => $ad->rejection_reason,
    ]);
}


    // حذف إعلان والإزالة من التخزين
    public function destroy($id)
    {
        $ad = Ad::find($id);

        if (!$ad) {
            return response()->json(['message' => 'الإعلان غير موجود'], 404);
        }

        if (is_array($ad->images)) {
            foreach ($ad->images as $imagePath) {
                $storagePath = ltrim(str_replace('/storage/', '', $imagePath), '/');
                if (Storage::disk('public')->exists($storagePath)) {
                    Storage::disk('public')->delete($storagePath);
                }
            }
        }

        $ad->delete();

        return response()->json(['message' => 'تم حذف الإعلان بنجاح'], 200);
    }
    public function pendingAds()
{
    // جلب الإعلانات التي تكون حالتها "قيد الانتظار" مع علاقة المستخدم، التصنيف، المدينة، والصور
    $ads = Ad::with(['user', 'category', 'city', 'images']) // تأكد من تضمين الصور هنا
        ->where('status', 'pending')  // تصفية الإعلانات التي تكون حالتها "قيد الانتظار"
        ->latest()  // ترتيب الإعلانات حسب الأحدث
        ->paginate(10);  // التصفح باستخدام الصفحات

    // تعديل روابط الصور داخل البيانات
    $ads->getCollection()->transform(function ($ad) {
        // إذا كانت الصور موجودة، استخدام أول صورة من مجموعة الصور
        if ($ad->images && ($ad->images instanceof \Illuminate\Support\Collection || is_array($ad->images))) {
            $ad->image_url = $ad->images->isNotEmpty()
                ? asset('storage/' . $ad->images->first()->path) // تضمين المسار الكامل للصورة
                : 'https://via.placeholder.com/300x200?text=No+Image'; // صورة افتراضية في حالة غياب الصورة
        } else {
            // إذا لم تكن هناك صور
            $ad->image_url = 'https://via.placeholder.com/300x200?text=No+Image';
        }

        return $ad;
    });

    return response()->json($ads);
}




}
