<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // عرض جميع الأقسام
    public function index()
    {
        return response()->json(Category::all());
    }

    // إنشاء قسم جديد
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::create([
            'name' => $request->name,
        ]);

        return response()->json(['message' => 'تم إنشاء القسم بنجاح', 'category' => $category], 201);
    }

    // تعديل قسم موجود
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category->update([
            'name' => $request->name,
        ]);

        return response()->json(['message' => 'تم تحديث القسم', 'category' => $category]);
    }

    // حذف قسم
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json(['message' => 'تم حذف القسم بنجاح']);
    }
}
