@extends('layouts.app')

@section('content')
@php $next = $events->first(); @endphp
<section class="hero">
    <div class="wrap">
        <div>
            <h1 class="big">See what is on and book your seat</h1>
            <p>Concerts, workshops and meetups in one list. You can see how many seats are left before you book.</p>
            <div class="acts">
                <a class="btn light" href="{{ route('events.index') }}">Browse events</a>
                @guest<a class="btn red" href="{{ route('register', ['as' => 'organiser']) }}">Run an event</a>@endguest
            </div>
        </div>
        @if ($next)
            <a class="ticket" href="{{ route('events.show', $next) }}">
                <x-poster :event="$next"/>
                <div class="top">
                    <p class="muted">Next event</p>
                    <h2 class="sub">{{ $next->title }}</h2>
                    <p>{{ $next->start_date->format('l, j F, g:i A') }}</p>
                </div>
                <div class="stub">
                    <span class="price num">{{ $next->priceLabel() }}</span>
                    <span class="num">{{ number_format($next->availableSpots()) }} seats left</span>
                </div>
            </a>
        @endif
    </div>
</section>

<section class="section wrap">
    <div class="headline">
        <h2 class="title">Coming up</h2>
        @if ($events->isNotEmpty())<a href="{{ route('events.index') }}">All events</a>@endif
    </div>
    @if ($events->isEmpty())
        <div class="empty"><h3 class="sub">No events are planned yet</h3><p>New events appear here as soon as an organiser publishes them.</p></div>
    @else
        <ul class="rows">@foreach ($events as $event)<x-event-row :event="$event"/>@endforeach</ul>
    @endif
</section>

<section class="section wrap split">
    <div>
        <h2 class="title">Selling tickets for your own event</h2>
        <p class="lead">Organisers get a page for each event, a live seat count and a list of what sold.</p>
        @guest<a class="btn" href="{{ route('register', ['as' => 'organiser']) }}">Apply as an organiser</a>@endguest
    </div>
    <div class="fold">
        <details open><summary class="sub">Who can publish an event</summary><p>Anyone can apply. An admin checks each organiser first, so visitors only see events from people who were approved.</p></details>
        <details><summary class="sub">What stops overselling</summary><p>Every ticket is counted, also when one booking holds several. Two people cannot take the last seat at the same time.</p></details>
        <details><summary class="sub">When plans change</summary><p>Keep an event as a draft until it is ready, or mark it as cancelled later. Guests can give tickets back until {{ config('eventhub.cancel_hours') }} hours before the start, and those seats go on sale again.</p></details>
    </div>
</section>
@endsection
