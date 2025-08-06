<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ad;
use App\Models\Complaint; // لو عندك جدول شكاوى

class DashboardController extends Controller
{
    public function stats()
    {
        $usersCount = User::count();
        $activeUsersCount = User::where('is_active', 1)->count();
        $inactiveUsersCount = User::where('is_active', 0)->count();

        $adsCount = Ad::count();
        $activeAdsCount = Ad::where('is_active', 1)->count();
        $inactiveAdsCount = Ad::where('is_active', 0)->count();

        $newAdsLast7Days = Ad::where('created_at', '>=', now()->subDays(7))->count();

        $complaintsCount = 0;
        if (class_exists(Complaint::class)) {
            $complaintsCount = Complaint::count();
        }

        return response()->json([
            'users_count' => $usersCount,
            'active_users_count' => $activeUsersCount,
            'inactive_users_count' => $inactiveUsersCount,

            'ads_count' => $adsCount,
            'active_ads_count' => $activeAdsCount,
            'inactive_ads_count' => $inactiveAdsCount,
            'new_ads_last_7_days' => $newAdsLast7Days,

            'complaints_count' => $complaintsCount,
        ]);
    }
}
