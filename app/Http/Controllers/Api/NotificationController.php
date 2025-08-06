<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $notifications = $user->notifications()->orderBy('created_at', 'desc')->take(20)->get();

        return response()->json($notifications);
    }

    public function unreadCount(Request $request)
    {
        $user = $request->user();

        $count = $user->unreadNotifications()->count();

        return response()->json(['unread_count' => $count]);
    }

    public function markAllRead(Request $request)
    {
        $user = $request->user();

        $user->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['message' => 'تم تعليم جميع الإشعارات كمقروءة']);
    }

    public function destroy($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->delete();

        return response()->json(['message' => 'Notification deleted successfully.']);
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json(['message' => 'Notification marked as read.']);
    }

    public function markMessagesAsRead()
    {
        auth()->user()
            ->unreadNotifications()
            ->where('type', 'App\Notifications\NewMessageNotification')
            ->update(['read_at' => now()]);

        return response()->json(['message' => 'تم تعليم جميع إشعارات الرسائل كمقروءة.']);
    }

    // دالة عد الرسائل غير المقروءة بناءً على الرسائل المستلمة (receivedMessages)
    public function unreadCounts()
    {
        $user = auth()->user();

        // افتراض أنك تستخدم عمود type في جدول messages للفصل بين الرسائل
        // مثلاً 'admin' و 'user'، قم بتعديل إذا كانت القيم مختلفة

        $adminMessages = $user->receivedMessages()
                              ->where('is_read', false)
                              ->where('type', 'admin')
                              ->count();

        $userMessages = $user->receivedMessages()
                             ->where('is_read', false)
                             ->where('type', 'user')
                             ->count();

        $tickets = $user->tickets()->where('read', false)->count();

        return response()->json([
            'admin_messages' => $adminMessages,
            'user_messages' => $userMessages,
            'tickets' => $tickets,
        ]);
    }

    public function markUserMessagesRead()
    {
        $user = auth()->user();

        $user->receivedMessages()
             ->where('is_read', false)
             ->where('type', 'user')
             ->update(['is_read' => true]);

        return response()->json(['message' => 'User messages marked as read.']);
    }

    public function markAdminMessagesRead()
    {
        $user = auth()->user();

        $user->receivedMessages()
             ->where('is_read', false)
             ->where('type', 'admin')
             ->update(['is_read' => true]);

        return response()->json(['message' => 'Admin messages marked as read.']);
    }
}
