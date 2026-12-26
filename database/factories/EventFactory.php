<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $start = now()->addDays(10)->startOfHour();

        return [
            'user_id' => User::factory()->state(['role' => 'organiser', 'is_approved' => true]),
            'title' => 'Sample event',
            'description' => 'A sample event used by the tests.',
            'start_date' => $start,
            'end_date' => $start->copy()->addHours(3),
            'location' => 'Alhamra, Lahore',
            'category' => 'Arts',
            'capacity' => 20,
            'price' => 500,
            'status' => 'Confirmed',
        ];
    }
}
