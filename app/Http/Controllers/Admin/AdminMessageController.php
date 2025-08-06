<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminMessage;
use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\AdminMessageNotification;

class AdminMessageController extends Controller
{
    /**
     * إرسال رسالة لمستخدم محدد أو لجميع المستخدمين
     */
    public function store(Request $request)
{
    $request->validate([
        'subject' => 'required|string|max:255',
        'body' => 'required|string',
        'user_id' => 'nullable|exists:users,id',
    ]);

    $adminId = auth()->id();

    if (!$request->user_id) {
        $users = User::all();
        foreach ($users as $user) {
            AdminMessage::create([
                'user_id' => $user->id,
                'subject' => $request->subject,
                'body' => $request->body,
            ]);

            // إشعار للمستخدم
            $user->notify(new AdminMessageNotification(
                $request->subject,
                $request->body,
                null,
                $adminId
            ));
        }
        return response()->json(['message' => '✅ تم إرسال الرسائل لجميع المستخدمين']);
    }

    // إرسال لمستخدم محدد
    $user = User::find($request->user_id);
    AdminMessage::create([
        'user_id' => $user->id,
        'subject' => $request->subject,
        'body' => $request->body,
    ]);

    $user->notify(new AdminMessageNotification(
        $request->subject,
        $request->body,
        null,
        $adminId
    ));

    return response()->json(['message' => '✅ تم إرسال الرسالة للمستخدم المحدد']);
}

    /**
     * عرض الرسائل التي استلمها المستخدم (API: /api/user/messages)
     */
    public function userMessages()
    {
        $user = auth()->user();

        $messages = AdminMessage::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json($messages);
    }
}
