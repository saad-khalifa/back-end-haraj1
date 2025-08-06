<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactMessage;

class ContactController extends Controller
{
    // عرض كل الرسائل
public function index(Request $request)
{
    $query = ContactMessage::query();

    // فلترة حسب حالة الرد (filter)
    if ($request->filter === 'replied') {
        $query->whereNotNull('reply');
    } elseif ($request->filter === 'not_replied') {
        $query->whereNull('reply');
    }

    // فلترة حسب البحث (search)
    if ($request->search) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('subject', 'like', "%{$search}%")
              ->orWhere('message', 'like', "%{$search}%");
        });
    }

    // الترتيب والصفحة
    $messages = $query->orderBy('created_at', 'desc')->paginate(10);

    return response()->json($messages);
}




// إرسال رد على رسالة
public function reply(Request $request, $id)
{
    $request->validate([
        'reply' => 'required|string|min:3',
    ]);

    $message = ContactMessage::findOrFail($id);
    $message->reply = $request->reply;
    $message->replied_at = now();
    $message->save();

    return response()->json([
        'success' => true,
        'message' => 'تم إرسال الرد.',
        'data' => $message,
    ]);
}

// حذف رسالة
public function destroy($id)
{
    $message = ContactMessage::findOrFail($id);
    $message->delete();

    return response()->json([
        'success' => true,
        'message' => 'تم حذف الرسالة.',
    ]);
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:5',
        ]);

        $contact = ContactMessage::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'تم إرسال رسالتك بنجاح. شكراً لتواصلك معنا.',
        ], 201);
    }
}
