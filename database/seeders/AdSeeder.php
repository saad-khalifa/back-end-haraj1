<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ad;
use App\Models\User;
use App\Models\Category;
use App\Models\City;

class AdSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $categories = Category::all();
        $cities = City::all();

        Ad::factory(0)->make()->each(function ($ad) use ($users, $categories, $cities) {
            $ad->user_id = $users->random()->id;
            $ad->category_id = $categories->random()->id;
            $ad->city_id = $cities->random()->id;
            $ad->save();
        });
    }
}
