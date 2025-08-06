<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\ContactReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactMessageController extends Controller
{
    /**
     * تعليم كل الردود كمقروءة
     */
    public function markAllRead()
    {
        $user = auth()->user();

        ContactReply::whereHas('contactMessage', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->where('is_read', false)
        ->update(['is_read' => true]);

        return response()->json(['message' => 'تم تعليم جميع ردود الإدارة كمقروءة']);
    }

    /**
     * إنشاء رسالة تواصل
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|min:10',
        ]);

        $message = ContactMessage::create([
              'user_id' => Auth::check() ? Auth::id() : null,
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return response()->json($message, 201);
    }

    /**
     * عرض رسائل المستخدم مع الردود وعلاقات المستخدمين
     */
    public function myMessages()
    {
        $user = Auth::user();

        $messages = ContactMessage::with(['replies.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($messages, 200);
    }

    /**
     * الرد على الرسالة
     */
   public function reply(Request $request, $id)
{
    $request->validate(['message' => 'required|string|min:1']);

    $ticket = ContactMessage::findOrFail($id);
    $user = Auth::user();

    $reply = $ticket->replies()->create([
        'message' => $request->message,
        'user_id' => ($user->is_admin == 1 ? null : $user->id),
    ]);

    // إرسال الإشعار فقط إذا الإدارة هي من ردت
    if ($ticket->user && $user->is_admin) {
        $ticket->user->notify(new \App\Notifications\TicketReplyNotification($reply));
    }

    return response()->json($reply->load('user'), 201);
}



    /**
     * عدد الردود غير المقروءة
     */
    public function unreadCount()
    {
        $user = auth()->user();

        $unreadCount = ContactReply::whereHas('contactMessage', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->where('is_read', false)
        ->whereNull('user_id') // فقط ردود الإدارة
        ->count();

        return response()->json(['unread_count' => $unreadCount]);
    }

    /**
     * عرض رسائل الإدارة
     */
    public function adminMessages()
    {
        $user = auth()->user();
        if ($user->is_admin) {
            return ContactMessage::with(['replies.user'])->latest()->paginate(10);
        }

        return response()->json(['message' => 'Unauthorized'], 403);
    }

    /**
     * عرض رسالة معينة مع الردود
     */
   public function adminMessage($id)
{
    // تحميل الرسالة مع علاقات replies.user و user (صاحب التذكرة)
    $message = ContactMessage::with(['replies.user', 'user'])->findOrFail($id);

    return response()->json($message, 200);
}

    public function deleteMyMessage($id)
{
    $user = auth()->user();
    $message = ContactMessage::findOrFail($id);

    if (optional($message->user)->id !== $user->id) {
        return response()->json(['message' => 'غير مصرح لك بحذف هذه الرسالة'], 403);
    }

    $message->replies()->delete();
    $message->delete();

    return response()->json(['message' => 'تم حذف الرسالة بنجاح']);
}


}
