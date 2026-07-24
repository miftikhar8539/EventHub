<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Event;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@eventhub.com',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
            'is_approved' => true,
        ]);

        // Organiser
        $organiser = User::create([
            'name' => 'Sarah Organiser',
            'email' => 'sarah@eventhub.com',
            'password' => Hash::make('Organiser@1'),
            'role' => 'organiser',
            'is_approved' => true,
        ]);

        // Attendees
        User::create([
            'name' => 'John Attendee',
            'email' => 'john@example.com',
            'password' => Hash::make('Attendee@1'),
            'role' => 'attendee',
            'is_approved' => true,
        ]);

        User::create([
            'name' => 'Emily Attendee',
            'email' => 'emily@example.com',
            'password' => Hash::make('Attendee@2'),
            'role' => 'attendee',
            'is_approved' => true,
        ]);

        // Sample Events (2 recent confirmed)
        Event::create([
            'user_id' => $organiser->id,
            'title' => 'Tech Conference 2024',
            'description' => 'Join us for the biggest tech conference of the year! Network with industry leaders and learn about the latest innovations.',
            'start_date' => now()->addDays(7),
            'end_date' => now()->addDays(7)->addHours(8),
            'location' => 'Convention Center, New York',
            'category' => 'Technology',
            'capacity' => 100,
            'price' => 50.00,
            'status' => 'Confirmed',
            'image' => null,
        ]);

        Event::create([
            'user_id' => $organiser->id,
            'title' => 'Summer Music Festival',
            'description' => 'Experience an unforgettable evening of live music performances from top artists. Food trucks and activities for all ages!',
            'start_date' => now()->addDays(14),
            'end_date' => now()->addDays(14)->addHours(5),
            'location' => 'Central Park, NYC',
            'category' => 'Music',
            'capacity' => 200,
            'price' => 25.00,
            'status' => 'Confirmed',
            'image' => null,
        ]);

        Event::create([
            'user_id' => $organiser->id,
            'title' => 'Business Networking Event',
            'description' => 'Connect with entrepreneurs and business professionals. Expand your network and discover new opportunities.',
            'start_date' => now()->addDays(3),
            'end_date' => now()->addDays(3)->addHours(4),
            'location' => 'Business Center, Downtown',
            'category' => 'Business',
            'capacity' => 50,
            'price' => 0.00,
            'status' => 'Confirmed',
            'image' => null,
        ]);
    }
}
