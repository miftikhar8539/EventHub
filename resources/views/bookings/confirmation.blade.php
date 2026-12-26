@extends('layouts.app')
@section('title', 'Ticket '.$booking->reference)
@section('noindex', '1')

@section('content')
@php $event = $booking->event; @endphp
<div class="wrap section" style="padding-top:clamp(2rem,5vw,3.5rem)">
    <div class="booked {{ session('booked') ? 'fresh' : '' }}">
        @if ($booking->isConfirmed())
            <svg class="tick noprint" viewBox="0 0 72 72" aria-hidden="true"><path class="ring" pathLength="1" d="M36 5a31 31 0 1 1-22 9"/><path class="mk" pathLength="1" d="m22 37 10 10 19-22"/></svg>
            <h1 class="title noprint">{{ session('booked') ? 'You are booked' : 'Your ticket' }}</h1>
            <p class="lead noprint" style="margin:.75rem 0 2rem">Show the reference at the door. The ticket stays under My tickets.</p>
        @else
            <h1 class="title">This booking is cancelled</h1>
            <p class="lead" style="margin:.75rem 0 2rem">The ticket below is no longer valid.</p>
        @endif

        <div class="ticket" @unless ($booking->isConfirmed()) style="opacity:.55" @endunless>
            <x-poster :event="$event" style="aspect-ratio:16/5"/>
            <div class="top">
                <h2 class="title" style="font-size:clamp(1.75rem,4vw,2.75rem)">{{ $event->title }}</h2>
                <dl class="facts">
                    <div><dt>Date</dt><dd>{{ $event->start_date->format('D, j M Y') }}</dd></div>
                    <div><dt>Doors</dt><dd>{{ $event->start_date->format('g:i A') }}</dd></div>
                    <div><dt>Place</dt><dd>{{ $event->location }}</dd></div>
                    <div><dt>Name</dt><dd>{{ $booking->user->name }}</dd></div>
                    <div><dt>Total</dt><dd class="num">{{ $booking->amountLabel() }}</dd></div>
                </dl>
            </div>
            <div class="stub">
                <div><p class="muted">Reference</p><p class="price num">{{ $booking->reference }}</p></div>
                <div style="text-align:right"><p class="muted">Admits</p><p class="price num">{{ $booking->quantity }}</p></div>
            </div>
        </div>

        <div class="acts noprint" style="margin-top:2.25rem">
            <a class="btn" href="{{ route('bookings.my') }}">My tickets</a>
            @if ($booking->isConfirmed())<button class="btn line" type="button" data-print>Print ticket</button>@endif
        </div>
    </div>
</div>
@endsection
