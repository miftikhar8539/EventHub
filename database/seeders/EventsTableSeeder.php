<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventsTableSeeder extends Seeder
{
    public function run()
    {
        $organiser = User::where('role', 'organiser')->first();

        if ($organiser) {
            Event::create([
                'user_id' => $organiser->id,
                'title' => 'Tech Conference 2024',
                'description' => 'Join us for the biggest tech conference of the year!',
                'start_date' => now()->addDays(7),
                'end_date' => now()->addDays(7)->addHours(8),
                'location' => 'Convention Center, NYC',
                'category' => 'Technology',
                'capacity' => 100,
                'price' => 50.00,
                'status' => 'Confirmed',
            ]);
        }
    }
}
