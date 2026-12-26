<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function create(Request $request, Event $event)
    {
        if ($problem = $this->problem($request, $event)) {
            return redirect()->route('events.show', $event)->with('error', $problem);
        }

        $max = min($event->availableSpots(), config('eventhub.max_tickets'));

        return view('bookings.create', compact('event', 'max'));
    }

    public function store(Request $request, Event $event)
    {
        $quantity = (int) $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.config('eventhub.max_tickets')],
        ], [
            'quantity.max' => 'One booking can hold up to :max tickets.',
        ])['quantity'];

        // The event row is locked while we count, so two people cannot both
        // take the last ticket.
        $result = DB::transaction(function () use ($request, $event, $quantity) {
            $event = Event::lockForUpdate()->findOrFail($event->id);

            if ($problem = $this->problem($request, $event)) {
                return $problem;
            }

            $left = $event->availableSpots();
            if ($quantity > $left) {
                throw ValidationException::withMessages([
                    'quantity' => $left === 1 ? 'Only 1 ticket is left. Choose 1.' : "Only {$left} tickets are left. Choose {$left} or fewer.",
                ]);
            }

            $booking = new Booking;
            $booking->user_id = $request->user()->id;
            $booking->event_id = $event->id;
            $booking->reference = 'BK-'.Str::upper(Str::random(10));
            $booking->status = 'Confirmed';
            $booking->quantity = $quantity;
            $booking->paid = ! $event->isFree();
            $booking->amount = $event->price * $quantity;
            $booking->save();

            return $booking;
        });

        if (is_string($result)) {
            return redirect()->route('events.show', $event)->with('error', $result);
        }

        return redirect()->route('bookings.confirmation', $result)->with('booked', true);
    }

    public function confirmation(Booking $booking)
    {
        Gate::authorize('view', $booking);
        $booking->load('event', 'user');

        return view('bookings.confirmation', compact('booking'));
    }

    public function myBookings(Request $request)
    {
        $bookings = $request->user()->bookings()->with('event')->latest()->paginate(10);

        return view('bookings.my-bookings', compact('bookings'));
    }

    public function cancel(Booking $booking)
    {
        Gate::authorize('cancel', $booking);

        if (! $booking->isConfirmed()) {
            return back()->with('error', 'This booking is already cancelled.');
        }

        if (! $booking->canStillCancel()) {
            return back()->with('error', 'Bookings can be cancelled until '.config('eventhub.cancel_hours').' hours before the event starts.');
        }

        $booking->status = 'Cancelled';
        $booking->save();

        return redirect()->route('bookings.my')->with('success', "Booking {$booking->reference} is cancelled. The tickets are back on sale.");
    }

    private function problem(Request $request, Event $event): ?string
    {
        if (! $request->user()->isAttendee()) {
            return 'Only attendee accounts can book tickets.';
        }

        if ($problem = $event->bookingProblem()) {
            return $problem;
        }

        $alreadyBooked = $request->user()->bookings()
            ->where('event_id', $event->id)->where('status', 'Confirmed')->exists();

        return $alreadyBooked ? 'You already have tickets for this event. Find them under My tickets.' : null;
    }
}
