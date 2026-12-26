<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private function form(array $change = []): array
    {
        return array_merge(['name' => 'Ali', 'email' => 'ali@example.com', 'password' => 'secret123', 'password_confirmation' => 'secret123', 'role' => 'attendee'], $change);
    }

    public function test_nobody_can_register_as_admin_or_approve_themselves(): void
    {
        $this->post('/register', $this->form(['role' => 'admin']))->assertSessionHasErrors('role');
        $this->post('/register', $this->form(['role' => 'organiser', 'is_approved' => 1]))->assertRedirect('/dashboard');
        $this->assertTrue(User::sole()->isPendingOrganiser());
    }

    public function test_the_session_id_changes_at_login(): void
    {
        $user = User::factory()->create(['password' => 'secret123', 'role' => 'attendee']);
        $this->get('/login');
        $before = session()->getId();

        $this->post('/login', ['email' => $user->email, 'password' => 'secret123'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($before, session()->getId());
    }

    public function test_guessing_passwords_is_slowed_down(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        foreach (range(1, 5) as $_) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong']);
        }
        $this->post('/login', ['email' => $user->email, 'password' => 'secret123'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_the_reset_form_does_not_tell_who_has_an_account(): void
    {
        $user = User::factory()->create();

        $this->post('/password/email', ['email' => $user->email])->assertSessionHas('status', $known = 'If an account uses this email, a link is on its way.');
        $this->post('/password/email', ['email' => 'nobody@example.com'])->assertSessionHas('status', $known);
    }

    public function test_admin_tools_are_for_admins(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_approved' => true]);
        $pending = User::factory()->create(['role' => 'organiser', 'is_approved' => false]);
        $guest = User::factory()->create(['role' => 'attendee', 'is_approved' => true]);

        $this->actingAs($guest)->get('/admin/users')->assertForbidden();
        $this->actingAs($guest)->put("/admin/organisers/{$pending->id}")->assertForbidden();
        $this->actingAs($guest)->put("/admin/users/{$guest->id}/role", ['role' => 'organiser'])->assertForbidden();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->put("/admin/organisers/{$pending->id}")->assertSessionHas('success');
        $this->assertTrue($pending->fresh()->canManageEvents());
        $this->actingAs($admin)->put("/admin/users/{$guest->id}/role", ['role' => 'organiser']);
        $this->assertTrue($guest->fresh()->isOrganiser());
        $this->actingAs($admin)->put("/admin/users/{$guest->id}/role", ['role' => 'admin'])->assertSessionHasErrors('role');
        $this->actingAs($admin)->put("/admin/users/{$admin->id}/role", ['role' => 'attendee'])->assertSessionHas('error');
        $this->actingAs($admin)->delete("/admin/organisers/{$guest->id}")->assertSessionHas('error');
        $this->assertModelExists($guest);
    }
}
