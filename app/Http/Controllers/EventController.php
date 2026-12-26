<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function home()
    {
        $events = Event::confirmed()->upcoming()->withSold()->orderBy('start_date')->take(5)->get();

        return view('events.home', compact('events'));
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', Rule::in(config('eventhub.categories'))],
            'date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:100'],
        ]);
        $filters = array_filter($filters, fn ($value) => filled($value));

        $events = Event::confirmed()->upcoming()->withSold()
            ->when($filters['q'] ?? null, fn ($query, $value) => $query->whereLike('title', $this->contains($value)))
            ->when($filters['category'] ?? null, fn ($query, $value) => $query->where('category', $value))
            ->when($filters['date'] ?? null, fn ($query, $value) => $query->whereDate('start_date', $value))
            ->when($filters['location'] ?? null, fn ($query, $value) => $query->whereLike('location', $this->contains($value)))
            ->orderBy('start_date')
            ->paginate(8)
            ->withQueryString();

        return view('events.index', compact('events', 'filters'));
    }

    public function show(Event $event)
    {
        // A hidden draft answers like a page that does not exist.
        abort_unless(Gate::allows('view', $event), 404);

        $event->load('organiser');
        $booking = auth()->user()?->bookings()->where('event_id', $event->id)->where('status', 'Confirmed')->first();

        return view('events.show', compact('event', 'booking'));
    }

    public function create()
    {
        Gate::authorize('create', Event::class);

        return view('events.form', ['event' => new Event(['status' => 'Draft'])]);
    }

    public function store(EventRequest $request)
    {
        $event = new Event($request->safe()->except('image'));
        $event->user_id = $request->user()->id;
        $this->saveImage($request, $event);
        $event->save();

        return redirect()->route('events.my')->with('success', "{$event->title} is saved.");
    }

    public function edit(Event $event)
    {
        Gate::authorize('update', $event);

        return view('events.form', compact('event'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $event->fill($request->safe()->except('image'));
        $this->saveImage($request, $event);
        $event->save();

        return redirect()->route('events.my')->with('success', "{$event->title} is updated.");
    }

    public function destroy(Event $event)
    {
        Gate::authorize('delete', $event);

        // Deleting would also erase the tickets people hold.
        if ($event->ticketsSold() > 0) {
            return back()->with('error', 'People hold tickets for this event. Set its status to Cancelled instead of deleting it.');
        }

        $image = $event->image;
        $event->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('events.my')->with('success', "{$event->title} is deleted.");
    }

    public function myEvents(Request $request)
    {
        $events = $request->user()->events()->withSold()->latest('start_date')->paginate(10);

        return view('events.my-events', compact('events'));
    }

    private function saveImage(EventRequest $request, Event $event): void
    {
        if (! config('eventhub.image_uploads') || $request->user()->isDemo() || ! $request->hasFile('image')) {
            return;
        }

        $old = $event->image;
        $event->image = $request->file('image')->store('events', 'public');

        if ($old) {
            Storage::disk('public')->delete($old);
        }
    }

    /** Search text is data: % and _ typed by a visitor match only themselves. */
    private function contains(string $value): string
    {
        return '%'.str_replace(['%', '_'], '', $value).'%';
    }
}
