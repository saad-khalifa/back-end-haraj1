<?php

namespace Database\Factories;

use App\Models\Ad;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdFactory extends Factory
{
    protected $model = Ad::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'category_id' => 1, // تأكد من وجود هذا التصنيف في قاعدة البيانات
            'city_id' => 1,     // تأكد من وجود هذه المدينة في قاعدة البيانات
        ];
    }
}
