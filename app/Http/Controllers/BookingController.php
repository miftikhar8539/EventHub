<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Event $event)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        // Only attendees can book
        if (!auth()->user()->isAttendee()) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Only attendees can book events.');
        }

        if ($event->status !== 'Confirmed') {
            return redirect()->route('events.show', $event)
                ->with('error', 'This event is not available for booking.');
        }

        if ($event->isFull()) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Sorry, this event is sold out!');
        }

        $existingBooking = Booking::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->where('status', 'Confirmed')
            ->first();

        if ($existingBooking) {
            return redirect()->route('events.show', $event)
                ->with('error', 'You have already booked this event!');
        }

        return view('bookings.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (!auth()->user()->isAttendee()) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Only attendees can book events.');
        }

        if ($event->status !== 'Confirmed') {
            return redirect()->route('events.show', $event)
                ->with('error', 'This event is not available for booking.');
        }

        if ($event->isFull()) {
            return redirect()->route('events.show', $event)
                ->with('error', 'Sorry, this event is sold out!');
        }

        $existingBooking = Booking::where('user_id', auth()->id())
            ->where('event_id', $event->id)
            ->where('status', 'Confirmed')
            ->first();

        if ($existingBooking) {
            return redirect()->route('events.show', $event)
                ->with('error', 'You have already booked this event!');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $event->availableSpots(),
        ]);

        $reference = 'BK-' . strtoupper(Str::random(8));
        $totalAmount = $event->price * $request->quantity;

        $booking = new Booking();
        $booking->user_id = auth()->id();
        $booking->event_id = $event->id;
        $booking->reference = $reference;
        $booking->status = 'Confirmed';
        $booking->paid = $event->price > 0 ? true : false;
        $booking->amount = $totalAmount;
        $booking->save();

        return redirect()->route('bookings.confirmation', $booking)
            ->with('success', 'Booking confirmed! Reference: ' . $reference);
    }

    public function confirmation(Booking $booking)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return view('bookings.confirmation', compact('booking'));
    }

    public function myBookings()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $bookings = Booking::where('user_id', auth()->id())
            ->with('event')
            ->latest()
            ->paginate(10);

        return view('bookings.my-bookings', compact('bookings'));
    }

    public function cancel(Booking $booking)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if ($booking->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($booking->status === 'Cancelled') {
            return redirect()->route('bookings.my')
                ->with('error', 'This booking is already cancelled.');
        }

        $event = $booking->event;
        $hoursDiff = now()->diffInHours($event->start_date, false);

        if ($hoursDiff < 24) {
            return redirect()->route('bookings.my')
                ->with('error', 'Cannot cancel booking less than 24 hours before event.');
        }

        $booking->status = 'Cancelled';
        $booking->save();

        return redirect()->route('bookings.my')
            ->with('success', 'Booking cancelled successfully!');
    }
}