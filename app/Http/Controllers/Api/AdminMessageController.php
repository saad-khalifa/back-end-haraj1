<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminMessageController extends Controller
{
    // دالة ترجع عدد الرسائل غير المقروءة
    public function unreadCount(Request $request)
    {
        $user = $request->user();

        // مثلاً تفترض عندك جدول notifications خاص برسائل الإدارة
        // أو جدول messages فيه حقل is_read
        // عدّل هذا الكود حسب جدولك
        $count = $user->receivedMessages()
                      ->where('is_read', false)
                      ->where('type', 'admin')
                      ->count();

        return response()->json(['unread_count' => $count]);
    }

    // إذا أردت تعليم الرسائل كمقروءة
    public function markAllRead(Request $request)
    {
        $user = $request->user();
        $user->receivedMessages()
             ->where('is_read', false)
             ->where('type', 'admin')
             ->update(['is_read' => true]);

        return response()->json(['message' => 'تم تعليم جميع رسائل الإدارة كمقروءة']);
    }
}
