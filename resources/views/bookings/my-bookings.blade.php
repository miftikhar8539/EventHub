@extends('layouts.app')
@section('title', 'My tickets')
@section('noindex', '1')

@section('content')
<div class="pagehead"><div class="wrap"><h1 class="title">My tickets</h1></div></div>
<div class="wrap section" style="padding-top:2.5rem">
    @if ($bookings->isEmpty())
        <div class="empty"><h2 class="sub">No tickets yet</h2><p>Pick an event and your ticket shows up here right after you book.</p><a class="btn" href="{{ route('events.index') }}">Browse events</a></div>
    @else
        <table class="table">
            <thead><tr><th>Event</th><th>Date</th><th>Reference</th><th>Tickets</th><th>Total</th><th>Status</th><th><span class="sr">Actions</span></th></tr></thead>
            <tbody>
            @foreach ($bookings as $booking)
                <tr>
                    <td><a href="{{ route('bookings.confirmation', $booking) }}"><strong>{{ $booking->event->title }}</strong></a></td>
                    <td data-label="Date" class="num">{{ $booking->event->start_date->format('j M Y') }}</td>
                    <td data-label="Reference" class="num">{{ $booking->reference }}</td>
                    <td data-label="Tickets" class="num">{{ $booking->quantity }}</td>
                    <td data-label="Total" class="num">{{ $booking->amountLabel() }}</td>
                    <td data-label="Status"><x-status :value="$booking->event->status === 'Cancelled' && $booking->isConfirmed() ? 'Event cancelled' : $booking->status"/></td>
                    <td class="act">@if ($booking->canStillCancel())<x-hold :action="route('bookings.cancel', $booking)" label="Hold to cancel" ask="Cancel this booking?"/>@endif</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <x-pages :list="$bookings"/>
    @endif
</div>
@endsection
