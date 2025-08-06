<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'سعد الخليفة',
            'email' => 'saad@gmail.com',
            'password' => Hash::make('621935'),
            'is_admin' => 1,
        ]);

        User::factory(0)->create();
    }
}
