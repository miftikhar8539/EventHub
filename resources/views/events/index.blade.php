@extends('layouts.app')
@section('title', 'Upcoming events')
@section('description', 'All upcoming events with date, place, price and seats left. Filter by category, date or city.')

@section('content')
<div class="pagehead"><div class="wrap"><h1 class="title">Upcoming events</h1></div></div>
<div class="wrap">
    <form class="filters" method="get" action="{{ route('events.index') }}" role="search">
        <x-field name="q" label="Name of the event" type="search" :value="$filters['q'] ?? ''"/>
        <x-field name="category" label="Category">
            <select id="category" name="category">
                <option value="">All</option>
                @foreach (config('eventhub.categories') as $category)<option @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>@endforeach
            </select>
        </x-field>
        <x-field name="date" label="Date" type="date" :value="$filters['date'] ?? ''"/>
        <x-field name="location" label="Place" :value="$filters['location'] ?? ''"/>
        <button class="btn">Search</button>
    </form>

    @if ($events->isEmpty())
        <div class="empty">
            <h2 class="sub">{{ $filters ? 'Nothing matches this search' : 'No events are planned yet' }}</h2>
            <p>{{ $filters ? 'Try another date or place, or remove the filters to see everything.' : 'New events appear here as soon as an organiser publishes them.' }}</p>
            @if ($filters)<a class="btn" href="{{ route('events.index') }}">Show all events</a>@endif
        </div>
    @else
        @if ($filters)<p style="margin-bottom:1rem">{{ $events->total() }} {{ Str::plural('event', $events->total()) }} found. <a href="{{ route('events.index') }}">Remove filters</a></p>@endif
        <ul class="rows">@foreach ($events as $event)<x-event-row :event="$event"/>@endforeach</ul>
        <x-pages :list="$events"/>
    @endif
    <div style="height:clamp(3rem,8vw,6rem)"></div>
</div>
@endsection
