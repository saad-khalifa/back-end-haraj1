<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ad;
use App\Models\AdImage;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateAdRequest;
use App\Http\Requests\StoreAdRequest;
use Illuminate\Http\JsonResponse;
use App\Notifications\AdStatusChangedNotification;
use Illuminate\Support\Facades\Log;

class AdController extends Controller
{
    // عرض كل الإعلانات الموافق عليها فقط
  public function index(Request $request)
{
    $query = Ad::where('status', 'approved')
        ->with(['user', 'category', 'city', 'images']) // تأكد من أنك قمت بتحميل العلاقة 'images'
        ->latest();

    // فلترة حسب المدينة
    if ($request->filled('city')) {
        $query->where('city_id', $request->city);
    }

    // فلترة حسب التصنيف
    if ($request->filled('category')) {
        $query->where('category_id', $request->category);
    }

    // فلترة حسب البحث النصي في العنوان أو الوصف
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    // جلب البيانات بالتجزئة (pagination) صفحة كل 10 إعلانات
    $ads = $query->paginate(10);

    // تعديل روابط الصور داخل البيانات المصفّحة
    $ads->getCollection()->transform(function ($ad) {
        // تأكد من أن $ad->images هو مصفوفة أو Collection
        $images = is_array($ad->images) ? $ad->images : json_decode($ad->images, true);

        // إذا كانت الصور موجودة، استخدام أول صورة من مجموعة الصور
        $ad->image_url = !empty($images) && is_array($images) && count($images) > 0
            ? asset('storage/' . $images[0]) // تضمين المسار الكامل للصورة
            : null;

        return $ad;
    });

    return response()->json($ads);
}






public function show($id)
{
    // جلب الإعلان مع العلاقات (المستخدم، التصنيف، المدينة، الصور)
    $ad = Ad::with(['user', 'category', 'city', 'images']) // إضافة علاقة الصور هنا
        ->find($id);

    if (!$ad) {
        return response()->json(['message' => 'الإعلان غير موجود'], 404);
    }

    // تعديل رابط الصورة إذا كانت موجودة
    if ($ad->images && ($ad->images instanceof \Illuminate\Support\Collection || is_array($ad->images))) {
        $ad->image_url = $ad->images->isNotEmpty()
            ? asset('storage/' . $ad->images->first()->path) // تضمين المسار الكامل للصورة
            : null;  // إذا لم تكن هناك صور، نضع null
    } else {
        // إذا لم تكن هناك صور، نضع null
        $ad->image_url = null;
    }

    return response()->json($ad);
}





    // إضافة إعلان جديد (تكون حالته pending)
    public function store(StoreAdRequest $request)
{
    $user = $request->user();
    $data = $request->validated();

    // تخزين الصور إذا كانت موجودة
    $imagePaths = [];
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $imageFile) {
            // تخزين الصورة في المجلد المناسب
            $path = $imageFile->store('ads_images', 'public'); // تأكد أن 'public' هو القرص الصحيح في config/filesystems.php
            $imagePaths[] = '/storage/' . $path;  // حفظ المسار في مصفوفة
        }
    }

    // إضافة مسار الصور إلى البيانات
    $data['images'] = json_encode($imagePaths);  // تحويل المصفوفة إلى JSON لحفظها في قاعدة البيانات

    // إضافة حالة الإعلان
    $data['status'] = 'pending';
    $data['rejection_reason'] = null; // نهيء سبب الرفض فارغ

    // إنشاء الإعلان وتخزينه
    $ad = $user->ads()->create($data);

    // تخزين الصور في جدول ad_images
    if (count($imagePaths) > 0) {
        foreach ($imagePaths as $path) {
            $ad->images()->create(['path' => $path]);  // ربط الصورة بالإعلان
        }
    }

    return response()->json($ad, 201);
}


    // تحديث إعلان موجود
public function update(UpdateAdRequest $request, $id)
{
    $ad = Ad::findOrFail($id);

    // تأكد من أن $ad->images ليس null
    if (is_null($ad->images)) {
        $ad->images = []; // تهيئة الصور كمصفوفة فارغة إذا كانت null
    }

    // تحديث الحقول الأساسية
    $ad->title = $request->title;
    $ad->description = $request->description;
    $ad->price = $request->price;
    $ad->city_id = $request->city_id;
    $ad->category_id = $request->category_id;

    // جلب الصور الحالية من قاعدة البيانات
    $existingImages = is_array($ad->images) ? $ad->images : json_decode($ad->images, true); // تأكد أن الصور هي مصفوفة

    // حذف الصور المطلوبة من التخزين
    $imagesToDelete = json_decode($request->input('images_to_delete', '[]'), true);
    if (!empty($imagesToDelete)) {
        foreach ($imagesToDelete as $imgPath) {
            // إزالة الصورة من مجموعة الصور الحالية
            $existingImages = array_filter($existingImages, fn($img) => $img !== $imgPath);
            // مسح الصورة من التخزين
            $storagePath = ltrim(str_replace('/storage/', '', $imgPath), '/');
            Storage::disk('public')->delete($storagePath);

            // حذف السجل من قاعدة البيانات في جدول ad_images
            $imageRecord = AdImage::where('ad_id', $ad->id)->where('path', $imgPath)->first();
            if ($imageRecord) {
                $imageRecord->delete(); // حذف السجل من جدول ad_images
            }
        }
    }

    // رفع صور جديدة وإضافتها
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $imageFile) {
            $path = $imageFile->store('ads_images', 'public');
            $existingImages[] = '/storage/' . $path; // إضافة الصورة الجديدة

            // إضافة السجل إلى جدول ad_images
            AdImage::create([
                'ad_id' => $ad->id,
                'path' => '/storage/' . $path,
            ]);
        }
    }

    // تحديث الصور في قاعدة البيانات
    $ad->images = array_values($existingImages); // إعادة تعيين الصور إلى الحقول
    $ad->status = 'pending'; // إعادة الإعلان للمراجعة بعد التعديل
    $ad->rejection_reason = null; // مسح سبب الرفض

    // حفظ التعديلات في قاعدة البيانات
    $ad->save();

    return response()->json([
        'message' => 'تم تحديث الإعلان بنجاح',
        'ad' => $ad,
    ]);
}








    // حذف إعلان مع حذف الصور من التخزين
    public function destroy($id): JsonResponse
    {
        $ad = Ad::find($id);

        if (!$ad) {
            return response()->json(['message' => 'الإعلان غير موجود'], 404);
        }

        // حذف الصور من التخزين
        if (is_array($ad->images)) {
            foreach ($ad->images as $imagePath) {
                $storagePath = ltrim(str_replace('/storage/', '', $imagePath), '/');
                if (Storage::disk('public')->exists($storagePath)) {
                    Storage::disk('public')->delete($storagePath);
                }
            }
        }

        $ad->delete();

        return response()->json(['message' => 'تم حذف الإعلان بنجاح']);
    }

    // إعلانات المستخدم الحالي مع حالة الإعلان وسبب الرفض
public function myAds(Request $request)
{
    $user = $request->user();

    // جلب الإعلانات الخاصة بالمستخدم مع علاقة المدينة والتصنيف والصور
    $ads = $user->ads()->with(['city', 'category', 'images'])  // تأكد من تضمين الصور هنا
        ->latest()  // ترتيب الإعلانات حسب الأحدث
        ->get();

    // تعديل روابط الصور داخل البيانات
    $ads = $ads->map(function ($ad) {
        // التحقق إذا كانت images مجموعة صحيحة (Collection)
        if ($ad->images && $ad->images instanceof \Illuminate\Support\Collection && $ad->images->isNotEmpty()) {
            $ad->image_url = asset('storage/' . $ad->images->first()->path); // تضمين المسار الكامل للصورة
        } else {
            $ad->image_url = 'https://via.placeholder.com/300x200?text=No+Image'; // صورة افتراضية في حالة غياب الصورة
        }

        // إضافة حالة الإعلان
        $ad->status_label = $this->getAdStatusLabel($ad->status);

        // إضافة سبب الرفض إذا كان مرفوضًا
        if ($ad->status === 'rejected' && $ad->rejection_reason) {
            $ad->rejection_reason = $ad->rejection_reason;
        } else {
            $ad->rejection_reason = null; // في حالة لم يكن مرفوضًا
        }

        return $ad;
    });

    return response()->json($ads);
}

// دالة مساعدة لإرجاع نص حالة الإعلان بناءً على قيمته
private function getAdStatusLabel($status)
{
    switch ($status) {
        case 'approved':
            return 'موافق عليه';
        case 'pending':
            return 'قيد الانتظار';
        case 'rejected':
            return 'مرفوض';
        default:
            return 'غير معروف';
    }
}





    public function publicDestroy($id)
    {
        return $this->destroy($id);
    }
        // تحديث حالة الإعلان وإرسال إشعار
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected',
        ]);

        $ad = Ad::findOrFail($id);
        $ad->status = $request->status;
        $ad->save();

        // إرسال إشعار للمستخدم صاحب الإعلان
        $ad->user->notify(new AdStatusChangedNotification($ad->id, $ad->status, $ad->title));

        return response()->json(['message' => 'تم تحديث حالة الإعلان وإرسال الإشعار']);
    }


}
