<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ad;
use App\Models\Category;
use App\Models\City;

class AdminDashboardController extends Controller
{
    // لا تضف __construct ولا أي Middleware
    public function stats()
    {
        return response()->json([
            'users_count' => User::count(),
            'ads_count' => Ad::count(),
            'categories_count' => Category::count(),
            'cities_count' => City::count(),
        ]);
    }
}
