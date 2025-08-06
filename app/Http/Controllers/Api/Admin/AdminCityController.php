<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use Illuminate\Validation\ValidationException;

class AdminCityController extends Controller
{
    // عرض كل المدن مع التصفح (pagination)
    public function index()
    {
        $cities = City::paginate(10); // يمكن تعديل عدد العناصر في الصفحة
        return response()->json($cities);
    }

    // عرض مدينة واحدة بالتفصيل
    public function show($id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json(['message' => 'المدينة غير موجودة'], 404);
        }

        return response()->json($city);
    }

    // إنشاء مدينة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:cities,name',
        ]);

        $city = City::create([
            'name' => $request->name,
        ]);

        return response()->json($city, 201);
    }

    // تحديث بيانات مدينة
    public function update(Request $request, $id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json(['message' => 'المدينة غير موجودة'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:cities,name,' . $city->id,
        ]);

        $city->name = $request->name;
        $city->save();

        return response()->json($city);
    }

    // حذف مدينة
    public function destroy($id)
    {
        $city = City::find($id);

        if (!$city) {
            return response()->json(['message' => 'المدينة غير موجودة'], 404);
        }

        $city->delete();

        return response()->json(['message' => 'تم حذف المدينة بنجاح']);
    }
}
