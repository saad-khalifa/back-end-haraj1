<?php

namespace App\Http\Controllers\Api;

use App\Models\Conversation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ConversationController extends Controller
{
    // جلب جميع المحادثات الخاصة بالمستخدم (مرسل أو مستقبل)
    public function index()
    {
        // $userId = Auth::id();

        // $conversations = Conversation::where('sender_id', $userId)
        //     ->orWhere('receiver_id', $userId)
        //     ->with(['sender', 'receiver'])
        //     ->latest()
        //     ->get();

        // return response()->json($conversations);
    }
}
