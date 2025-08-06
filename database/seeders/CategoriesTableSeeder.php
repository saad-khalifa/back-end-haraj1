<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            'سيارات',
            'عقارات',
            'إلكترونيات',
            'أثاث',
            'وظائف',
            'خدمات',
            'أجهزة كهربائية',
            'موبايلات',
            'ألعاب',
            'ملابس',
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
