<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitiesTableSeeder extends Seeder
{
    public function run()
    {
        $cities = [
            ['name' => 'دمشق'],
            ['name' => 'حلب'],
            ['name' => 'حمص'],
            ['name' => 'اللاذقية'],
            ['name' => 'حماة'],
            ['name' => 'دير الزور'],
            ['name' => 'الرقة'],
            ['name' => 'إدلب'],
            ['name' => 'السويداء'],
            ['name' => 'درعا'],
            ['name' => 'القنيطرة'],
            ['name' => 'ريف دمشق'],
            ['name' => 'حسكة'],
        ];

        DB::table('cities')->insert($cities);
    }
}
