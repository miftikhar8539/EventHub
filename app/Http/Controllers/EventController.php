<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Home Page - Landing Page (Hero + Recent Events only)
     */
    public function home()
    {
        $recentEvents = Event::where('status', 'Confirmed')
            ->latest()
            ->take(2)
            ->get();

        return view('events.home', compact('recentEvents'));
    }

    /**
     * All Events Page - Full listing with filters (Only Confirmed)
     */
    public function index()
    {
        $query = Event::where('status', 'Confirmed');

        // Filters
        if (request('category')) {
            $query->where('category', request('category'));
        }
        if (request('date')) {
            $query->whereDate('start_date', request('date'));
        }
        if (request('location')) {
            $query->where('location', 'like', '%' . request('location') . '%');
        }

        $events = $query->latest()->paginate(6);

        return view('events.index', compact('events'));
    }

    /**
     * Show create event form (Organiser/Admin only)
     */
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (!auth()->user()->isOrganiser() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action. Only organisers and admins can create events.');
        }

        return view('events.create');
    }

    /**
     * Store new event
     */
    public function store(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (!auth()->user()->isOrganiser() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action. Only organisers and admins can create events.');
        }

        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'location' => 'required|min:3',
            'category' => 'nullable|max:100',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:Draft,Confirmed,Cancelled',
            'image' => 'nullable|image|max:2048',
        ]);

        $event = new Event($request->all());
        $event->user_id = auth()->id();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public');
            $event->image = $path;
        }

        $event->save();

        return redirect()->route('events.my')
            ->with('success', 'Event created successfully!');
    }

    /**
     * Show single event (Public)
     */
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    /**
     * Show edit form (Owner/Admin only)
     */
    public function edit(Event $event)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (auth()->id() !== $event->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action. You can only edit your own events.');
        }

        return view('events.edit', compact('event'));
    }

    /**
     * Update event (Owner/Admin only)
     */
    public function update(Request $request, Event $event)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (auth()->id() !== $event->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action. You can only update your own events.');
        }

        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'location' => 'required|min:3',
            'category' => 'nullable|max:100',
            'capacity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:Draft,Confirmed,Cancelled',
        ]);

        $event->update($request->all());

        return redirect()->route('events.my')
            ->with('success', 'Event updated successfully!');
    }

    /**
     * Delete event (Owner/Admin only)
     */
    public function destroy(Event $event)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (auth()->id() !== $event->user_id && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action. You can only delete your own events.');
        }

        if ($event->image) {
            Storage::disk('public')->delete($event->image);
        }

        $event->delete();

        return redirect()->route('events.my')
            ->with('success', 'Event deleted successfully!');
    }

    /**
     * My Events - Organiser's own events (All statuses)
     */
    public function myEvents()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        if (!auth()->user()->isOrganiser() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action. Only organisers can view their events.');
        }

        $events = Event::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('events.my-events', compact('events'));
    }
}