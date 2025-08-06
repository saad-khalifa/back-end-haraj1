<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessagesController extends Controller
{
    // تأكد من حماية الراوت بالـ middleware الخاص بالمشرف

    public function index()
    {
        $messages = ContactMessage::latest()->get();
        return response()->json($messages);
    }
}
