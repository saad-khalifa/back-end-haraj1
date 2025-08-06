<?php

namespace Database\Seeders;

use App\Models\Ad;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Database\Seeder;

class DashboardTestDataSeeder extends Seeder
{
    public function run()
    {
        // حذف البيانات القديمة (اختياري)
        Ad::truncate();
        Complaint::truncate();
        User::where('id', '!=', 1)->delete(); // حافظ على المستخدم الأول (مثلاً المدير)

        // إنشاء مستخدمين عاديين
        User::factory()->count(10)->create();

        // إنشاء إعلانات (بعضها مميزة)
        Ad::factory()->count(50)->create([
            'user_id' => User::inRandomOrder()->first()->id,
        ]);

        // تحديث بعض الإعلانات لتكون مميزة
        Ad::inRandomOrder()->limit(10)->update(['is_featured' => true]);

        // إنشاء شكاوى
        Complaint::factory()->count(5)->create([
            'user_id' => User::inRandomOrder()->first()->id,
        ]);
    }
}
