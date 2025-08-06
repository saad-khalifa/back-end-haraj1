<?php

namespace Database\Factories;

use App\Models\Complaint;
use App\Models\User;
use App\Models\Ad;
use Illuminate\Database\Eloquent\Factories\Factory;

class ComplaintFactory extends Factory
{
    protected $model = Complaint::class;

    public function definition()
    {
        return [
            'user_id' => User::factory(),
            'ad_id' => Ad::factory(),
            'content' => $this->faker->sentence(10),
            'status' => $this->faker->randomElement(['pending', 'reviewed', 'rejected']),
        ];
    }
}
