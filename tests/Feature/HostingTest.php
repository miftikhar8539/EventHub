<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HostingTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_sitemap_is_valid_xml_and_lists_public_events_only(): void
    {
        $owner = User::factory()->create();
        $public = Event::factory()->for($owner, 'organiser')->create();
        $draft = Event::factory()->for($owner, 'organiser')->create(['status' => 'Draft']);

        $response = $this->get('/sitemap.xml')->assertOk();
        $this->assertStringStartsWith('<?xml version="1.0"', $response->getContent());
        $this->assertNotFalse(simplexml_load_string($response->getContent()));
        $response->assertSee(route('events.show', $public))->assertDontSee(route('events.show', $draft).'<', false);
    }
}
