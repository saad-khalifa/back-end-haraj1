<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class CurrentUserController extends Controller
{
    public function index()
    {
        // بيانات مستخدم وهمي بدون تحقق تسجيل دخول (بدون حماية)
        return response()->json([
            'id' => 1,
            'name' => 'المستخدم التجريبي',
        ]);
    }
}
