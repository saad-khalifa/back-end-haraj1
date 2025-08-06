<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'ad_id' => 'required|exists:ads,id',
            'message' => 'required|string',
        ]);

        $complaint = Complaint::create([
            'user_id' => $request->user()->id,
            'ad_id' => $request->ad_id,
            'message' => $request->message,
        ]);

        return response()->json(['message' => 'تم تقديم الشكوى', 'data' => $complaint]);
    }
}
