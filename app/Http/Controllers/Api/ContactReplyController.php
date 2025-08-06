<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Models\ContactReply;
use Illuminate\Support\Facades\Auth;

class ContactReplyController extends Controller
{
    /**
     * عرض كل الردود على رسالة محددة
     */
    public function index($contactMessageId)
    {
        $replies = ContactReply::where('contact_message_id', $contactMessageId)
            ->with('user:id,name')
            ->orderBy('created_at')
            ->get();

        return response()->json($replies);
    }

    /**
     * إنشاء رد جديد
     */
    public function store(Request $request, $messageId)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $contactMessage = ContactMessage::findOrFail($messageId);

        $reply = ContactReply::create([
            'contact_message_id' => $contactMessage->id,
            'user_id' => Auth::check() ? Auth::id() : null, // null يعني الإدارة
            'message' => $request->message,
        ]);

        return response()->json(['success' => true, 'reply' => $reply]);
    }

    /**
     * الرد على رسالة (نسخة مشابهة للـstore)
     */
    public function reply(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|min:3',
        ]);

        $message = ContactMessage::findOrFail($id);

        ContactReply::create([
            'contact_message_id' => $message->id,
            'user_id' => Auth::check() ? Auth::id() : null, // null يعني الإدارة
            'message' => $request->message,
        ]);

        // تحديث تاريخ الرد
        $message->replied_at = now();
        $message->save();

        return response()->json(['message' => 'تم إرسال الرد بنجاح']);
    }

    /**
     * حذف رد
     */
   public function destroy($id)
{
    $reply = \App\Models\ContactReply::findOrFail($id);

    $user = Auth::user();  // <- إضافة هذا السطر مهم جداً

    $isOwner = $reply->contactMessage && $reply->contactMessage->user_id === $user->id;
    $isReplyOwner = $reply->user_id === $user->id;
    $isAdmin = $user->is_admin;

    if ($isOwner || $isReplyOwner || $isAdmin) {
        $reply->delete();
        return response()->json(['message' => 'تم حذف الرد بنجاح']);
    }

    return response()->json(['message' => 'غير مصرح لك بحذف هذا الرد'], 403);
}




}
