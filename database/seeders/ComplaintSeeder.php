<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Complaint;
use App\Models\User;
use App\Models\Ad;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $ads = Ad::all();

        foreach ($ads->take(10) as $ad) {
            Complaint::create([
                'user_id' => $users->random()->id,
                'ad_id' => $ad->id,
                'content' => 'هذا إعلان مخالف.',
                'status' => 'new',
            ]);
        }

        dump('✅ تم إنشاء شكاوى وهمية.');
    }
}
