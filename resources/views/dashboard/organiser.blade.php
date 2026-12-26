@extends('layouts.app')
@section('title', 'Dashboard')
@section('noindex', '1')

@section('content')
@if (auth()->user()->isPendingOrganiser())
    <div class="wrap section"><div class="empty">
        <h1 class="title">Your account is waiting for approval</h1>
        <p>An admin checks every new organiser. After that you can create events here. Until then you can look around.</p>
        <a class="btn" href="{{ route('events.index') }}">Browse events</a>
    </div></div>
@else
    <div class="pagehead"><div class="wrap"><h1 class="title">Dashboard</h1><a class="btn light" href="{{ route('events.create') }}">New event</a></div></div>
    <div class="wrap section" style="padding-top:2.5rem">
        <div class="figures num">
            <div><b>{{ config('eventhub.currency') }} {{ number_format($revenue) }}</b>Ticket sales</div>
            <div><b>{{ number_format($tickets) }}</b>Tickets sold</div>
            <div><b>{{ $drafts }}</b>{{ Str::plural('Draft', $drafts) }} not published</div>
        </div>
        <div class="headline"><h2 class="sub">Your next events</h2><a href="{{ route('events.my') }}">All my events</a></div>
        @if ($next->isEmpty())
            <div class="empty" style="padding-top:0"><p>Nothing is planned. Create an event and set it to Confirmed when it is ready.</p></div>
        @else
            <ul class="rows">@foreach ($next as $event)<x-event-row :event="$event"/>@endforeach</ul>
        @endif
    </div>
@endif
@endsection
