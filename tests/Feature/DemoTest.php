<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use App\Support\DemoData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['eventhub.demo' => true, 'eventhub.demo_password' => 'demo-pass-1']);
    }

    public function test_visitors_cannot_publish_or_change_public_events_with_the_shared_account(): void
    {
        DemoData::reset('demo-pass-1');
        $organiser = User::firstWhere('email', 'organiser@eventhub.test');
        $public = $organiser->events()->confirmed()->first();
        $form = ['title' => 'Mine', 'description' => 'Something a visitor typed.', 'location' => 'Lahore', 'capacity' => 10, 'price' => 0,
            'start_date' => now()->addDays(3)->toDateTimeString(), 'end_date' => now()->addDays(4)->toDateTimeString()];

        $this->actingAs($organiser)->post('/events', $form + ['status' => 'Confirmed'])->assertSessionHasErrors('status');
        $this->actingAs($organiser)->post('/events', $form + ['status' => 'Draft'])->assertRedirect('/my-events');
        $this->actingAs($organiser)->put("/events/{$public->id}", $form + ['status' => 'Draft'])->assertForbidden();
        $this->actingAs($organiser)->delete("/events/{$public->id}")->assertForbidden();
    }

    public function test_the_first_visit_of_a_day_puts_the_samples_back(): void
    {
        $this->get('/')->assertOk()->assertSee('Laravel evening');
        $organiser = User::firstWhere('email', 'organiser@eventhub.test');
        $ids = $organiser->events()->pluck('id')->sort()->values();
        Event::factory()->create(['user_id' => $organiser->id, 'title' => 'Left behind', 'status' => 'Draft']);
        $sold = Booking::sum('quantity');

        $this->get('/')->assertOk();
        $this->assertDatabaseHas('events', ['title' => 'Left behind']);

        $this->travel(40)->days();
        $this->get('/')->assertOk()->assertSee('Laravel evening');
        $this->assertDatabaseMissing('events', ['title' => 'Left behind']);
        $this->assertEquals($ids, $organiser->events()->pluck('id')->sort()->values());
        $this->assertEquals($sold, Booking::sum('quantity'));
    }

    public function test_nothing_is_reset_on_a_normal_site(): void
    {
        config(['eventhub.demo' => false]);
        $this->get('/')->assertOk();
        $this->assertDatabaseCount('events', 0);
    }
}
