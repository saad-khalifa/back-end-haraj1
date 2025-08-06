<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ticket;
use App\Models\Reply; // موديل الردود، تأكد أنه موجود
use App\Notifications\NewTicketNotification;
use App\Notifications\TicketReplyNotification;

class TicketController extends Controller
{
    // جلب عدد التذاكر غير المقروءة (قد تحتاج تعديل حسب منطقتك)
    public function unreadCount(Request $request)
    {
        $user = $request->user();

        // جلب عدد التذاكر غير المقروءة للمستخدم
        $count = Ticket::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        return response()->json(['unread_count' => $count]);
    }

    // جلب جميع التذاكر للمستخدم الحالي
    public function index()
    {
        $user = Auth::user();

        $tickets = Ticket::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($tickets);
    }

    // إنشاء تذكرة جديدة مع إرسال إشعار
    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $ticket = Ticket::create([
            'user_id' => $user->id,
            'subject' => $request->subject,
            'message' => $request->message,
            'is_read' => false,
        ]);

        // إرسال إشعار للمستخدم (الإشعار يخزن في جدول notifications)
        $user->notify(new NewTicketNotification($ticket));

        return response()->json($ticket, 201);
    }

    // تعليم تذكرة كمقروءة
    public function markAsRead($id)
    {
        $user = Auth::user();

        $ticket = Ticket::where('id', $id)->where('user_id', $user->id)->first();

        if (!$ticket) {
            return response()->json(['message' => 'التذكرة غير موجودة'], 404);
        }

        $ticket->is_read = true;
        $ticket->save();

        return response()->json(['message' => 'تم تعليم التذكرة كمقروءة']);
    }

    // حذف تذكرة
    public function destroy($id)
    {
        $user = Auth::user();

        $ticket = Ticket::where('id', $id)->where('user_id', $user->id)->first();

        if (!$ticket) {
            return response()->json(['message' => 'التذكرة غير موجودة'], 404);
        }

        $ticket->delete();

        return response()->json(['message' => 'تم حذف التذكرة']);
    }

    // إضافة رد على تذكرة مع إرسال إشعار لصاحب التذكرة
    public function reply(Request $request, $id)
    {
        $user = Auth::user();

        $ticket = Ticket::findOrFail($id);

        // تحقق صلاحية الرد - هنا فقط صاحب التذكرة أو أدمن يمكنهم الرد
        if ($ticket->user_id !== $user->id && !$user->is_admin) {
            return response()->json(['message' => 'غير مصرح لك بالرد على هذه التذكرة'], 403);
        }

        $request->validate([
            'message' => 'required|string',
        ]);

        // نفترض أن علاقة replies في موديل Ticket موجودة وترجع Reply models
        $reply = $ticket->replies()->create([
            'user_id' => $user->id,
            'message' => $request->message,
        ]);

        // إرسال إشعار لصاحب التذكرة (في حال الرد من الأدمن)
        if ($user->is_admin) {
            $ticket->user->notify(new TicketReplyNotification($reply));
        }

        return response()->json(['message' => 'تم إضافة الرد بنجاح', 'reply' => $reply]);
    }
    public function markAllRepliesRead()
{
    $user = Auth::user();

    if (!$user) {
        return response()->json(['error' => 'غير مصرح'], 401);
    }

    Reply::whereNull('read_at')
        ->whereHas('ticket', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })
        ->update(['read_at' => now()]);

    return response()->json(['message' => 'تم تعليم كل الردود كمقروءة'], 200);
}
public function markAllRead()
    {
        $user = Auth::user();

        // افترض أن التذاكر (رسائل التواصل) تُخزن في جدول tickets مع حقل read

        $user->tickets()->where('read', false)->update(['read' => true]);

        return response()->json(['message' => 'Tickets marked as read.']);
    }
}
