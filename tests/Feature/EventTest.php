<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, bool $approved = true): User
    {
        return User::factory()->create(['role' => $role, 'is_approved' => $approved]);
    }

    private function form(array $change = []): array
    {
        return array_merge([
            'title' => 'Book fair', 'description' => 'Second hand books, all day long.',
            'start_date' => now()->addDays(5)->format('Y-m-d\TH:i'), 'end_date' => now()->addDays(5)->addHours(4)->format('Y-m-d\TH:i'),
            'location' => 'Lahore', 'category' => 'Arts', 'capacity' => 30, 'price' => 100, 'status' => 'Confirmed',
        ], $change);
    }

    public function test_public_pages_open(): void
    {
        $event = Event::factory()->create();

        foreach (['/', '/events', "/events/{$event->id}", '/login', '/register', '/password/reset', '/privacy', '/sitemap.xml'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/nothing-here')->assertNotFound()->assertSee('not on the list');
    }

    public function test_the_event_title_is_part_of_the_address(): void
    {
        $event = Event::factory()->create(['title' => 'Lahore Tech Meetup', 'status' => 'Confirmed']);
        $address = url("/events/{$event->id}-lahore-tech-meetup");

        $this->assertSame($address, route('events.show', $event));
        $this->get($address)->assertOk();
        $this->get("/events/{$event->id}")->assertOk()->assertSee('<link rel="canonical" href="'.$address.'">', false);
        $this->get('/events/lahore')->assertNotFound();
    }

    public function test_an_organiser_who_is_not_approved_cannot_create_events(): void
    {
        $organiser = $this->user('organiser', approved: false);

        $this->actingAs($organiser)->get('/events/create')->assertForbidden();
        $this->actingAs($organiser)->post('/events', $this->form())->assertForbidden();
        $this->actingAs($organiser)->get('/dashboard')->assertOk()->assertSee('waiting for approval');
        $this->assertDatabaseCount('events', 0);
    }

    public function test_an_approved_organiser_creates_an_event_in_their_own_name(): void
    {
        $organiser = $this->user('organiser');
        $other = $this->user('organiser');

        $this->actingAs($organiser)->post('/events', $this->form(['user_id' => $other->id]))->assertRedirect('/my-events');
        $this->assertDatabaseHas('events', ['title' => 'Book fair', 'user_id' => $organiser->id]);
    }

    public function test_an_organiser_sees_their_own_figures_only(): void
    {
        $organiser = $this->user('organiser');
        $mine = Event::factory()->create(['user_id' => $organiser->id, 'title' => 'My fair', 'price' => 500, 'capacity' => 10]);
        Event::factory()->create(['user_id' => $organiser->id, 'title' => 'My draft', 'status' => 'Draft']);
        $theirs = Event::factory()->create(['title' => 'Their fair', 'price' => 900, 'capacity' => 10]);

        $this->actingAs($this->user('attendee'))->post("/events/{$mine->id}/book", ['quantity' => 3]);
        $this->actingAs($this->user('attendee'))->post("/events/{$theirs->id}/book", ['quantity' => 2]);

        $this->actingAs($organiser)->get('/dashboard')->assertOk()
            ->assertViewHas('revenue', 1500.0)->assertViewHas('tickets', 3)->assertViewHas('drafts', 1)
            ->assertSee('My fair')->assertDontSee('Their fair');
        $this->actingAs($organiser)->get('/my-events')->assertOk()->assertSee('My draft')->assertDontSee('Their fair');
    }

    public function test_attendees_and_guests_cannot_create_events(): void
    {
        $this->post('/events', $this->form())->assertRedirect('/login');
        $this->actingAs($this->user('attendee'))->post('/events', $this->form())->assertForbidden();
    }

    public function test_only_the_owner_or_an_admin_can_change_an_event(): void
    {
        $event = Event::factory()->create();

        $this->actingAs($this->user('organiser'))->put("/events/{$event->id}", $this->form())->assertForbidden();
        $this->actingAs($this->user('organiser'))->delete("/events/{$event->id}")->assertForbidden();
        $this->actingAs($this->user('admin'))->put("/events/{$event->id}", $this->form(['user_id' => 999]))->assertRedirect();
        $this->assertSame('Book fair', $event->fresh()->title);
        $this->assertSame($event->user_id, $event->fresh()->user_id);
    }

    public function test_a_draft_is_hidden_from_everyone_but_its_owner(): void
    {
        $draft = Event::factory()->create(['status' => 'Draft']);

        $this->get("/events/{$draft->id}")->assertNotFound();
        $this->actingAs($this->user('attendee'))->get("/events/{$draft->id}")->assertNotFound();
        $this->actingAs($draft->organiser)->get("/events/{$draft->id}")->assertOk();
    }

    public function test_past_events_are_not_listed(): void
    {
        Event::factory()->create(['title' => 'Old one', 'start_date' => now()->subDay(), 'end_date' => now()->subHours(20)]);
        Event::factory()->create(['title' => 'New one']);

        $this->get('/events')->assertSee('New one')->assertDontSee('Old one');
    }

    public function test_filters_narrow_the_list(): void
    {
        Event::factory()->create(['title' => 'Jazz night', 'category' => 'Music', 'location' => 'Karachi']);
        Event::factory()->create(['title' => 'Code camp', 'category' => 'Technology']);

        $this->get('/events?category=Music')->assertSee('Jazz night')->assertDontSee('Code camp');
        $this->get('/events?location=lahore')->assertSee('Code camp')->assertDontSee('Jazz night');
        $this->get('/events?q=JAZZ')->assertSee('Jazz night')->assertDontSee('Code camp');
        $this->get('/events?q=%25')->assertOk();
    }

    public function test_text_from_people_is_escaped(): void
    {
        $event = Event::factory()->create(['title' => '<script>alert(1)</script>', 'description' => '</script><script>alert(2)</script>']);

        $this->get("/events/{$event->id}")->assertOk()->assertDontSee('<script>alert(', false);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'DENY')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Content-Security-Policy');
    }
}
