<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function guest(): User
    {
        return User::factory()->create(['role' => 'attendee', 'is_approved' => true]);
    }

    private function book(Event $event, int $quantity, ?User $guest = null)
    {
        return $this->actingAs($guest ?? $this->guest())->post("/events/{$event->id}/book", ['quantity' => $quantity]);
    }

    public function test_a_booking_stores_how_many_tickets_it_holds(): void
    {
        $event = Event::factory()->create(['price' => 500]);

        $this->book($event, 3)->assertRedirect();
        $booking = Booking::sole();
        $this->assertSame(3, $booking->quantity);
        $this->assertEquals(1500, $booking->amount);
        $this->get("/bookings/{$booking->id}")->assertOk()->assertSee($booking->reference);
    }

    public function test_tickets_are_counted_not_bookings(): void
    {
        $event = Event::factory()->create(['capacity' => 5]);

        $this->book($event, 4)->assertRedirect();
        $this->assertSame(1, $event->fresh()->availableSpots());
        $this->book($event, 2)->assertSessionHasErrors('quantity');
        $this->book($event, 1)->assertRedirect();
        $this->assertTrue($event->fresh()->isFull());
        $this->book($event, 1)->assertSessionHas('error', 'All tickets are sold.');
        $this->assertSame(5, (int) Booking::sum('quantity'));
    }

    public function test_quantity_is_checked_on_the_server(): void
    {
        $event = Event::factory()->create(['capacity' => 100]);

        foreach ([0, -2, 11] as $quantity) {
            $this->book($event, $quantity)->assertSessionHasErrors('quantity');
        }
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_closed_events_cannot_be_booked(): void
    {
        foreach ([['status' => 'Draft'], ['status' => 'Cancelled'], ['start_date' => now()->subHour(), 'end_date' => now()->addHour()]] as $state) {
            $this->book(Event::factory()->create($state), 1)->assertSessionHas('error');
        }
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_one_person_books_an_event_once_and_organisers_do_not_book(): void
    {
        $event = Event::factory()->create();
        $guest = $this->guest();

        $this->book($event, 1, $guest)->assertRedirect();
        $this->book($event, 1, $guest)->assertSessionHas('error');
        $this->book($event, 1, $event->organiser)->assertSessionHas('error');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_a_booking_belongs_to_its_guest(): void
    {
        $this->book(Event::factory()->create(), 1);
        $booking = Booking::sole();

        $this->actingAs($this->guest())->get("/bookings/{$booking->id}")->assertForbidden();
        $this->actingAs($this->guest())->delete("/bookings/{$booking->id}")->assertForbidden();
        $this->assertSame('Confirmed', $booking->fresh()->status);
    }

    public function test_cancelling_gives_the_seats_back_and_leaves_the_revenue(): void
    {
        $event = Event::factory()->create(['capacity' => 10, 'price' => 700]);
        $guest = $this->guest();
        $this->book($event, 4);
        $this->book($event, 2, $guest);

        $this->actingAs($guest)->delete('/bookings/'.$guest->bookings()->sole()->id)->assertRedirect('/bookings');
        $this->assertSame(6, $event->fresh()->availableSpots());

        $admin = User::factory()->create(['role' => 'admin', 'is_approved' => true]);
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertViewHas('revenue', 2800.0)->assertViewHas('tickets', 4);
    }

    public function test_it_is_too_late_to_cancel_on_the_day(): void
    {
        $event = Event::factory()->create(['start_date' => now()->addHours(10), 'end_date' => now()->addHours(12)]);
        $this->book($event, 1);

        $this->delete('/bookings/'.Booking::sole()->id)->assertSessionHas('error');
        $this->assertSame('Confirmed', Booking::sole()->status);
    }

    public function test_an_event_with_tickets_cannot_be_deleted_or_shrunk_below_them(): void
    {
        $event = Event::factory()->create(['capacity' => 10]);
        $this->book($event, 6);
        $this->actingAs($event->organiser);

        $this->delete("/events/{$event->id}")->assertSessionHas('error');
        $this->assertModelExists($event);
        $this->put("/events/{$event->id}", ['capacity' => 5])->assertSessionHasErrors('capacity');
    }
}
