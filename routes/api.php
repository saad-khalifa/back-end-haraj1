<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdController;
use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\ComplaintController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\CurrentUserController;
use App\Http\Controllers\Api\Admin\AdminCityController;
use App\Http\Controllers\Api\Admin\AdminAdController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\UserMessageController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Api\ContactReplyController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TicketController;

// 🔐 Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// ✅ Check auth
Route::middleware('auth:sanctum')->get('/check-auth', function (Request $request) {
    return response()->json([
        'auth' => Auth::check(),
        'user' => Auth::user(),
        'id' => Auth::id(),
    ]);
});

// 📩 رسائل تواصل معنا
Route::middleware('auth:sanctum')->post('/contact', [ContactMessageController::class, 'store']);


Route::middleware('auth:sanctum')->get('/my/contact-messages', [ContactMessageController::class, 'myMessages']);


// 📨 رسائل بين المستخدمين (إعلانات)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/ads/{ad}/contact', [ContactMessageController::class, 'send']);

    Route::get('/messages/conversations', [MessageController::class, 'conversations']);
    Route::get('/messages/conversation/{userId}', [MessageController::class, 'conversation']);
    Route::get('/messages/chat/{userId}', [MessageController::class, 'chatWithUser']);
    Route::post('/messages/send', [MessageController::class, 'send']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::delete('/messages/{id}', [MessageController::class, 'destroy']);
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount']);
    Route::post('/messages/mark-as-read/{otherUserId}', [MessageController::class, 'markAsRead']);
});

// راوت عرض رسائل الإدارة للمستخدم (مثلاً)
Route::middleware('auth:sanctum')->get('/user/admin-messages', [AdminMessageController::class, 'userMessages']);

// راوت إرسال رسالة من الإدارة (يحتاج صلاحية Admin)
Route::middleware(['auth:sanctum', IsAdmin::class])->post('/admin/messages', [AdminMessageController::class, 'store']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/messages', [UserMessageController::class, 'index']);
    Route::get('/user/messages/{id}', [UserMessageController::class, 'show']); // اختياري
});


// 🌍 بيانات عامة
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/cities', [CityController::class, 'index']);
Route::get('/ads', [AdController::class, 'index']);
Route::get('/ads/latest', [AdController::class, 'latest']);
Route::get('/ads/{id}', [AdController::class, 'show']);
Route::get('/users', fn () => \App\Models\User::select('id', 'name')->get());
Route::get('/current-user', [CurrentUserController::class, 'index']);
Route::middleware('auth:sanctum')->get('/user', [AuthController::class, 'user']);
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

// ⭐ المفضلة
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/{adId}', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{adId}', [FavoriteController::class, 'destroy']);
    Route::get('/favorites/check/{adId}', [FavoriteController::class, 'check']);
    Route::post('/favorites/toggle/{adId}', [FavoriteController::class, 'toggle']);
});

// 📢 الشكاوى
Route::middleware('auth:sanctum')->post('/complaints', [ComplaintController::class, 'store']);

// 👤 إدارة الإعلانات والمستخدمين (admin)
Route::middleware(['auth:sanctum', IsAdmin::class])->group(function () {
    // الإعلانات
    Route::get('/admin/ads', [AdminAdController::class, 'index']);
    Route::get('/admin/ads/pending', [AdminAdController::class, 'pendingAds']);
    Route::patch('/admin/ads/{id}/status', [AdminAdController::class, 'updateStatus']);
    Route::post('/admin/ads/{id}/approve', [AdminAdController::class, 'approve']);
    Route::delete('/admin/ads/{id}', [AdminAdController::class, 'destroy']);

    // المستخدمين
    Route::get('/admin/users', [AdminUserController::class, 'index']);
    Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy']);
    Route::put('/admin/users/{id}/toggle-admin', [AdminUserController::class, 'toggleAdmin']);

    // الأقسام والمدن
    Route::post('/admin/categories', [CategoryController::class, 'store']);
        Route::get('/admin/categories', [CategoryController::class, 'index']);
    Route::put('/admin/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy']);

    Route::apiResource('/admin/cities', AdminCityController::class)->only(['index', 'store', 'update', 'destroy']);

    // إحصائيات المدير
    Route::get('/admin/dashboard/stats', [AdminDashboardController::class, 'stats']);
});

// 📢 إدارة إعلانات المستخدم
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/my-ads', [AdController::class, 'myAds']);
    Route::post('/ads', [AdController::class, 'store']);
    Route::put('/ads/{id}', [AdController::class, 'update']);
    Route::delete('/ads/{id}', [AdController::class, 'destroy']);
});

Route::middleware('auth:sanctum')->put('/profile', [UserController::class, 'updateProfile']);

Route::middleware('auth:api')->group(function () {
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
    Route::post('/notifications/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);
Route::post('/notifications/mark-messages-read', [NotificationController::class, 'markMessagesAsRead']);

});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead']);

    Route::post('/ads/{id}/status', [AdController::class, 'updateStatus']);

    Route::post('/messages', [MessageController::class, 'store']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/messages/unread-count', [MessageController::class, 'unreadCount']);
    Route::get('/tickets/unread-count', [TicketController::class, 'unreadCount']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tickets/unread-count', [TicketController::class, 'unreadCount']);
    Route::get('/tickets', [TicketController::class, 'index']);
    Route::post('/tickets', [TicketController::class, 'store']);
    Route::post('/tickets/{id}/read', [TicketController::class, 'markAsRead']);
    Route::delete('/tickets/{id}', [TicketController::class, 'destroy']);
    Route::post('/tickets/{id}/reply', [TicketController::class, 'reply']);

});
Route::middleware('auth:sanctum')->get('/tickets/unread-count', [ContactMessageController::class, 'unreadCount']);
Route::middleware('auth:sanctum')->post('/tickets/mark-all-read', [TicketController::class, 'markAllRepliesRead']);


Route::middleware('auth:sanctum')->get('/admin-messages/unread-count', function () {
    return response()->json([
        'unread_count' => auth()->user()->unreadNotifications()
            ->where('type', 'App\Notifications\AdminMessageNotification')
            ->count(),
    ]);
});
Route::middleware('auth:sanctum')->post('/admin-messages/mark-all-read', function () {
    auth()->user()->unreadNotifications()
        ->where('type', 'App\Notifications\AdminMessageNotification')
        ->update(['read_at' => now()]);

    return response()->json(['message' => 'تم التعليم كمقروء']);
});

Route::middleware('auth:sanctum')->group(function () {
    // جلب العدادات معاً
    Route::get('/notifications/unread-counts', [NotificationController::class, 'unreadCounts']);

    // تعليم رسائل المستخدم كمقروءة
    Route::post('/notifications/mark-user-messages-read', [NotificationController::class, 'markUserMessagesRead']);

    // تعليم رسائل الإدارة كمقروءة
    Route::post('/notifications/mark-admin-messages-read', [NotificationController::class, 'markAdminMessagesRead']);

    // تعليم كل رسائل التواصل (التذاكر) كمقروءة
    Route::post('/tickets/mark-all-read', [TicketController::class, 'markAllRead']);
});
Route::middleware('auth:sanctum')->get('/notifications/list', [NotificationController::class, 'list']);
Route::middleware('auth:api')->group(function () {

Route::post('/contact-messages', [ContactMessageController::class, 'store']);
Route::get('/contact-messages/my', [ContactMessageController::class, 'myMessages']);
Route::post('admin/contact-messages/{id}/reply', [ContactMessageController::class, 'reply']);
Route::get('/contact-messages/unread-count', [ContactMessageController::class, 'unreadCount']);
});
Route::middleware('auth:api')->group(function () {
    Route::delete('/contact-replies/{id}', [ContactReplyController::class, 'destroy']);
    Route::delete('/contact-messages/{id}', [ContactMessageController::class, 'deleteMyMessage']);

});

Route::middleware('auth:sanctum')->get('admin/contact-messages', [ContactMessageController::class, 'adminMessages']);
Route::middleware(['auth:sanctum'])->get('/admin/contact-messages/{id}', [ContactMessageController::class, 'adminMessage']);
Route::middleware('auth:sanctum')->post('/contact-messages/mark-all-read', [ContactMessageController::class, 'markAllRead']);
