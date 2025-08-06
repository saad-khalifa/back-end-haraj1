<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMessageController extends Controller
{
    /**
     * جلب الرسائل الخاصة بالمستخدم الحالي
     */
    public function index()
    {
        $user = Auth::user();

        $messages = AdminMessage::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($messages);
    }

    /**
     * عرض رسالة واحدة (اختياري)
     */
    public function show($id)
    {
        $message = AdminMessage::where('user_id', Auth::id())->findOrFail($id);

        return response()->json($message);
    }
}
