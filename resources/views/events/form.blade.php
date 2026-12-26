@extends('layouts.app')
@section('title', $event->exists ? 'Edit event' : 'New event')
@section('noindex', '1')

@section('content')
<div class="pagehead"><div class="wrap"><h1 class="title">{{ $event->exists ? 'Edit event' : 'New event' }}</h1></div></div>
<div class="wrap section" style="padding-top:2.5rem">
    <form class="form" method="post" action="{{ $event->exists ? route('events.update', $event) : route('events.store') }}" enctype="multipart/form-data">
        @csrf @if ($event->exists) @method('PUT') @endif
        <x-field name="title" label="Title" :value="$event->title" required maxlength="120"/>
        <x-field name="description" label="Description" type="textarea" :value="$event->description" required maxlength="5000" hint="What happens, who it is for and what to bring."/>
        <div class="two">
            <x-field name="start_date" label="Starts" type="datetime-local" :value="$event->start_date?->format('Y-m-d\TH:i')" required/>
            <x-field name="end_date" label="Ends" type="datetime-local" :value="$event->end_date?->format('Y-m-d\TH:i')" required/>
        </div>
        <div class="two">
            <x-field name="location" label="Place" :value="$event->location" required maxlength="160" hint="Venue and city"/>
            <x-field name="category" label="Category">
                <select id="category" name="category">
                    <option value="">None</option>
                    @foreach (config('eventhub.categories') as $category)<option @selected(old('category', $event->category) === $category)>{{ $category }}</option>@endforeach
                </select>
            </x-field>
        </div>
        <div class="two">
            <x-field name="capacity" label="Seats" type="number" :value="$event->capacity" required min="1" max="100000"/>
            <x-field name="price" label="Price per person ({{ config('eventhub.currency') }})" type="number" :value="$event->exists ? (float) $event->price : 0" required min="0" max="99999" step="0.01" hint="0 makes the event free."/>
        </div>
        <x-field name="status" label="Status" hint="Draft: only you see it. Confirmed: people can book. Cancelled: the page says so and booking stops.">
            <select id="status" name="status" required>
                @foreach (['Draft', 'Confirmed', 'Cancelled'] as $status)<option @selected(old('status', $event->status) === $status)>{{ $status }}</option>@endforeach
            </select>
        </x-field>
        @if (config('eventhub.image_uploads'))
            <x-field name="image" label="Photo" type="file" accept="image/jpeg,image/png,image/webp" hint="Optional. JPG, PNG or WebP up to 2 MB. Without a photo EventHub draws a poster."/>
        @endif
        <div class="acts">
            <button class="btn">{{ $event->exists ? 'Save changes' : 'Save event' }}</button>
            <a class="btn line" href="{{ route('events.my') }}">Back</a>
        </div>
    </form>
    @if ($event->exists)
        <div class="form" style="margin-top:4rem;border-top:1px solid var(--line);padding-top:1.75rem">
            <h2 class="sub">Delete this event</h2>
            @if ($event->ticketsSold())
                <p class="muted">People hold tickets, so it cannot be deleted. Set the status to Cancelled instead.</p>
            @else
                <p class="muted" style="margin-bottom:1rem">It disappears for good. Hold the button to confirm.</p>
                <x-hold :action="route('events.destroy', $event)" label="Delete event" ask="Delete this event for good?"/>
            @endif
        </div>
    @endif
</div>
@endsection
