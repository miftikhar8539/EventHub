@extends('layouts.app')
@section('title', $event->title)
@section('canonical', route('events.show', $event))
@section('description', Str::limit(preg_replace('/\s+/', ' ', $event->description), 150))
@if ($event->status !== 'Confirmed') @section('noindex', '1') @endif
@php
    $problem = $event->bookingProblem();
    $viewer = auth()->user();
    $canBook = ! $problem && ! $booking && (! $viewer || $viewer->isAttendee());
@endphp
@section('body', $canBook ? 'has-bar' : '')

@push('head')
@if ($event->status !== 'Draft')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org', '@type' => 'Event',
    'name' => $event->title, 'description' => $event->description,
    'startDate' => $event->start_date->toIso8601String(), 'endDate' => $event->end_date->toIso8601String(),
    'eventStatus' => 'https://schema.org/'.($event->status === 'Cancelled' ? 'EventCancelled' : 'EventScheduled'),
    'location' => ['@type' => 'Place', 'name' => $event->location, 'address' => $event->location],
    'organizer' => ['@type' => 'Person', 'name' => $event->organiser->name],
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@endpush

@section('content')
<div class="wrap section event" style="padding-top:clamp(1.5rem,4vw,3rem)">
    <article>
        <x-poster :event="$event"/>
        <h1 class="title" style="margin-top:2rem">{{ $event->title }}</h1>
        <dl class="facts">
            <div><dt>Date</dt><dd>{{ $event->start_date->format('l, j F Y') }}</dd></div>
            <div><dt>Time</dt><dd>{{ $event->start_date->format('g:i A') }} to {{ $event->end_date->format($event->end_date->isSameDay($event->start_date) ? 'g:i A' : 'j M, g:i A') }}</dd></div>
            <div><dt>Place</dt><dd>{{ $event->location }}</dd></div>
            <div><dt>Organiser</dt><dd>{{ $event->organiser->name }}</dd></div>
        </dl>
        <div class="prose">{{ $event->description }}</div>
    </article>

    <aside class="side" id="book">
        <div class="ticket">
            <div class="top">
                <p class="price num">{{ $event->priceLabel() }}</p>
                @unless ($event->isFree())<p class="muted">per person</p>@endunless
                <div class="seats num" style="margin-top:1.25rem">
                    {{ $event->isFull() ? 'Sold out' : number_format($event->availableSpots()).' of '.number_format($event->capacity).' seats left' }}
                    <i style="--sold:{{ round($event->ticketsSold() / $event->capacity * 100) }}%"></i>
                </div>
            </div>
            <div class="stub">
                @if ($booking)
                    <div style="width:100%"><p style="margin-bottom:1rem">You have {{ $booking->quantity }} {{ Str::plural('ticket', $booking->quantity) }}.</p>
                    <a class="btn wide" href="{{ route('bookings.confirmation', $booking) }}">Show my ticket</a></div>
                @elseif ($canBook)
                    <a class="btn wide" href="{{ route('bookings.create', $event) }}">{{ $viewer ? 'Book tickets' : 'Log in to book' }}</a>
                @else
                    <p>{{ $problem ?? 'Only attendee accounts can book tickets.' }}</p>
                @endif
            </div>
        </div>
        @can('update', $event)
            <div class="acts" style="margin-top:1.75rem">
                <a class="btn line small" href="{{ route('events.edit', $event) }}">Edit event</a>
            </div>
        @endcan
    </aside>
</div>
@if ($canBook)
    <div class="bar"><span class="price num">{{ $event->priceLabel() }}</span><a class="btn" href="{{ route('bookings.create', $event) }}">{{ $viewer ? 'Book tickets' : 'Log in to book' }}</a></div>
@endif
@endsection
