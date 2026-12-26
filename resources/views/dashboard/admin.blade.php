@extends('layouts.app')
@section('title', 'Dashboard')
@section('noindex', '1')

@section('content')
<div class="pagehead"><div class="wrap"><h1 class="title">Dashboard</h1><a class="btn light" href="{{ route('events.create') }}">New event</a></div></div>
<div class="wrap section" style="padding-top:2.5rem">
    <div class="figures num">
        <div><b>{{ config('eventhub.currency') }} {{ number_format($revenue) }}</b>Ticket sales, cancelled bookings left out</div>
        <div><b>{{ number_format($tickets) }}</b>Tickets sold</div>
        <div><b>{{ $upcoming }}</b>Upcoming events</div>
        <div><b>{{ $people }}</b>Accounts</div>
    </div>

    <section class="block">
        <h2 class="sub">Organisers waiting for approval</h2>
        @forelse ($pending as $person)
            <div class="person">
                <div><strong>{{ $person->name }}</strong><br><span class="muted">{{ $person->email }}, applied {{ $person->created_at->diffForHumans() }}</span></div>
                <div class="acts">
                    <form action="{{ route('admin.approve-organiser', $person) }}" method="post">@csrf @method('PUT')<button class="btn small">Approve</button></form>
                    <x-hold :action="route('admin.reject-organiser', $person)" label="Hold to decline" ask="Decline this request and remove the account?"/>
                </div>
            </div>
        @empty
            <p class="muted">Nobody is waiting.</p>
        @endforelse
    </section>

    <section class="block">
        <h2 class="sub">Latest bookings</h2>
        @if ($recent->isEmpty())
            <p class="muted">No bookings yet.</p>
        @else
            <table class="table">
                <thead><tr><th>Event</th><th>Guest</th><th>Reference</th><th>Tickets</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($recent as $booking)
                    <tr>
                        <td><a href="{{ route('bookings.confirmation', $booking) }}"><strong>{{ $booking->event->title }}</strong></a></td>
                        <td data-label="Guest">{{ $booking->user->name }}</td>
                        <td data-label="Reference" class="num">{{ $booking->reference }}</td>
                        <td data-label="Tickets" class="num">{{ $booking->quantity }}</td>
                        <td data-label="Total" class="num">{{ $booking->amountLabel() }}</td>
                        <td data-label="Status"><x-status :value="$booking->status"/></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </section>
</div>
@endsection
