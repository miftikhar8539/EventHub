<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return match (true) {
            $user->isAdmin() => view('dashboard.admin', $this->admin()),
            $user->isOrganiser() => view('dashboard.organiser', $this->organiser($user)),
            default => redirect()->route('bookings.my'),
        };
    }

    private function admin(): array
    {
        return [
            // Cancelled bookings are not income.
            'revenue' => (float) Booking::where('status', 'Confirmed')->where('paid', true)->sum('amount'),
            'tickets' => (int) Booking::where('status', 'Confirmed')->sum('quantity'),
            'upcoming' => Event::confirmed()->upcoming()->count(),
            'people' => User::count(),
            'pending' => User::where('role', 'organiser')->where('is_approved', false)->oldest()->get(),
            'recent' => Booking::with('event', 'user')->latest()->take(8)->get(),
        ];
    }

    private function organiser(User $user): array
    {
        $bookings = Booking::whereIn('event_id', $user->events()->select('id'))->where('status', 'Confirmed');

        return [
            'revenue' => (float) (clone $bookings)->where('paid', true)->sum('amount'),
            'tickets' => (int) (clone $bookings)->sum('quantity'),
            'next' => $user->events()->confirmed()->upcoming()->withSold()->orderBy('start_date')->take(5)->get(),
            'drafts' => $user->events()->where('status', 'Draft')->count(),
        ];
    }
}
