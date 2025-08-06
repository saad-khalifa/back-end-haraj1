<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run()
    {
        $cities = [
            'دمشق',
            'حلب',
            'اللاذقية',
            'حمص',
            'حماه',
            'دير الزور',
            'الرقة',
            'السويداء',
            'القنيطرة',
            'درعا',
            'إدلب',
            'حسكة',
            'الرّيف',
        ];

        foreach ($cities as $city) {
            City::create(['name' => $city]);
        }
    }
}
