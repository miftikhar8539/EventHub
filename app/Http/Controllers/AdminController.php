<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Approve an organiser
     */
    public function approveOrganiser(User $user)
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if user is organiser
        if ($user->role !== 'organiser') {
            return redirect()->route('dashboard')
                ->with('error', 'This user is not an organiser.');
        }

        // Approve organiser
        $user->is_approved = true;
        $user->save();

        return redirect()->route('dashboard')
            ->with('success', 'Organiser ' . $user->name . ' approved successfully!');
    }

    /**
     * Reject an organiser (delete account)
     */
    public function rejectOrganiser(User $user)
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if user is organiser
        if ($user->role !== 'organiser') {
            return redirect()->route('dashboard')
                ->with('error', 'This user is not an organiser.');
        }

        // Delete organiser account
        $user->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Organiser rejected and account deleted.');
    }
}