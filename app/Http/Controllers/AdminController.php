<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Every route here sits behind the "admin" gate, see routes/web.php. */
class AdminController extends Controller
{
    public function users()
    {
        $users = User::withCount(['events', 'bookings'])->orderBy('name')->paginate(15);

        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        // Admin accounts are never made or unmade from the browser.
        if ($user->isAdmin()) {
            return back()->with('error', 'Admin accounts cannot be changed here.');
        }

        $role = $request->validate(['role' => ['required', Rule::in(['attendee', 'organiser'])]])['role'];

        $user->role = $role;
        $user->is_approved = true;
        $user->save();

        return back()->with('success', "{$user->name} is now an {$role}.");
    }

    public function approveOrganiser(User $user)
    {
        if (! $user->isPendingOrganiser()) {
            return back()->with('error', 'This account is not waiting for approval.');
        }

        $user->is_approved = true;
        $user->save();

        return back()->with('success', "{$user->name} can now publish events.");
    }

    public function rejectOrganiser(User $user)
    {
        // Only a waiting account can be removed, never one that runs events.
        if (! $user->isPendingOrganiser()) {
            return back()->with('error', 'This account is not waiting for approval.');
        }

        $user->delete();

        return back()->with('success', "The request from {$user->name} is declined and the account is removed.");
    }
}
