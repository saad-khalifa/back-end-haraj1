<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
{
    return response()->json(User::paginate(10));
}


    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->is_admin) {
            return response()->json(['error' => 'لا يمكن حذف مشرف'], 403);
        }
        $user->delete();
        return response()->json(['message' => 'تم الحذف']);
    }

    public function toggleAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->is_admin = !$user->is_admin;
        $user->save();
        return response()->json(['message' => 'تم تعديل الصلاحية']);
    }
}
