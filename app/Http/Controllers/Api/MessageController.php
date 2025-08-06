<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\AdminMessageNotification;

class MessageController extends Controller
{
    // عرض المحادثات للمستخدم الحالي
    public function conversations(Request $request)
    {
        $user = $request->user();

        $conversations = Message::with(['sender', 'receiver'])
            ->where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->orderByDesc('created_at')
            ->get()
            ->unique(fn($msg) => $msg->sender_id === $user->id ? $msg->receiver_id : $msg->sender_id)
            ->values();

        return response()->json($conversations);
    }

    // حفظ رسالة جديدة وإرسال إشعار عند رسالة من الإدارة
    public function store(Request $request)
{
    $user = $request->user();

    $request->validate([
        'receiver_id' => 'required|exists:users,id',
        'message'     => 'required|string',
        'ad_id'       => 'nullable|exists:ads,id',
    ]);

    $message = Message::create([
        'sender_id'   => $user->id,
        'receiver_id' => $request->receiver_id,
        'message'     => $request->message,
        'ad_id'       => $request->ad_id,
    ]);

    $receiver = User::find($request->receiver_id);

    if ($receiver) {
        // هنا التعديل
        $receiver->notify(new \App\Notifications\NewMessageNotification([
            'title' => '✉️ رسالة جديدة من مستخدم',
            'content' => $request->message,
            'sender_id' => $user->id,
            'ad_id' => $request->ad_id,
        ]));
    }

    return response()->json([
        'message' => 'تم إرسال الرسالة',
        'data'    => $message,
    ]);
}





    // حذف رسالة (للمرسل أو المستقبل فقط)
    public function destroy($id)
    {
        $user = Auth::user();
        $message = Message::findOrFail($id);

        if ($message->sender_id !== $user->id && $message->receiver_id !== $user->id) {
            return response()->json(['error' => 'لا تملك صلاحية حذف هذه الرسالة'], 403);
        }

        $message->delete();
        return response()->json(['message' => 'تم حذف الرسالة بنجاح']);
    }

    // عرض الرسائل بين المستخدم الحالي ومستخدم آخر
    public function chatWithUser(Request $request, $userId)
    {
        $authUserId = $request->user()->id;

        $messages = Message::with(['sender', 'receiver'])
            ->where(function ($q) use ($authUserId, $userId) {
                $q->where('sender_id', $authUserId)->where('receiver_id', $userId);
            })
            ->orWhere(function ($q) use ($authUserId, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $authUserId);
            })
            ->orderBy('created_at')
            ->get();

        return response()->json($messages);
    }

    // عدد الرسائل غير المقروءة (اختياري: فقط من المستخدمين)
    public function unreadCount(Request $request)
    {
        $user = $request->user();

        $query = Message::where('receiver_id', $user->id)
                        ->where('is_read', false);

        if ($request->query('from_users_only') === 'true') {
            $query->whereHas('sender', fn($q) => $q->where('is_admin', false));
        }

        return response()->json(['unread_count' => $query->count()]);
    }

    // تعليم كل الرسائل من مستخدم معين كمقروءة
    public function markAsRead($otherUserId)
    {
        $user = Auth::user();

        Message::where('sender_id', $otherUserId)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['message' => 'تم تعليم الرسائل كمقروءة']);
    }
}
