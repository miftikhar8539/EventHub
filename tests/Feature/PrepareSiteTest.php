<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrepareSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_empty_database_gets_an_admin_and_sample_events_once(): void
    {
        config(['eventhub.admin_email' => 'owner@example.com', 'eventhub.admin_password' => 'first-password-1']);
        $this->artisan('eventhub:prepare')->assertSuccessful();

        $admin = User::where('role', 'admin')->sole();
        $this->assertSame('owner@example.com', $admin->email);
        $this->assertGreaterThan(0, Event::count());

        // A later build must not undo a password that was changed in the site.
        $admin->update(['password' => 'changed-password-2']);
        $hash = $admin->fresh()->password;
        $this->artisan('eventhub:prepare')->assertSuccessful();
        $this->assertSame($hash, $admin->fresh()->password);
    }

    public function test_a_build_without_a_database_does_not_fail(): void
    {
        config(['database.default' => 'pgsql', 'database.connections.pgsql.url' => null]);
        $this->artisan('eventhub:prepare')->expectsOutputToContain('No database is connected')->assertSuccessful();
        config(['database.default' => 'sqlite']);
    }
}
