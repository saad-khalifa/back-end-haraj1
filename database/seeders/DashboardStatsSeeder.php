<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Complaint;
use App\Models\Ad;
use App\Models\User;

class DashboardStatsSeeder extends Seeder
{
    public function run()
    {
        // إنشاء 10 شكاوى عشوائية
        Complaint::factory()->count(10)->create();

        // تحديث بعض الإعلانات لتكون نشطة ومميزة
        Ad::factory()->count(5)->create([
            'active' => true,
            'is_featured' => true,
        ]);

        // إنشاء إعلانات أخرى نشطة فقط
        Ad::factory()->count(15)->create([
            'active' => true,
            'is_featured' => false,
        ]);

        // إنشاء إعلانات غير نشطة
        Ad::factory()->count(10)->create([
            'active' => false,
            'is_featured' => false,
        ]);
    }
}
