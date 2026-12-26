@extends('layouts.app')
@section('title', 'My events')
@section('noindex', '1')

@section('content')
<div class="pagehead"><div class="wrap"><h1 class="title">My events</h1><a class="btn light" href="{{ route('events.create') }}">New event</a></div></div>
<div class="wrap section" style="padding-top:2.5rem">
    @if (auth()->user()->isDemo())<p class="note" style="margin-bottom:1.5rem">This demo account is shared. Public events are locked, new ones stay drafts, and everything is reset each day.</p>@endif
    @if ($events->isEmpty())
        <div class="empty"><h2 class="sub">You have no events yet</h2><p>Create one as a draft first. Nobody else sees it until you set it to Confirmed.</p><a class="btn" href="{{ route('events.create') }}">New event</a></div>
    @else
        <table class="table">
            <thead><tr><th>Event</th><th>Date</th><th>Status</th><th>Price</th><th>Tickets sold</th><th><span class="sr">Actions</span></th></tr></thead>
            <tbody>
            @foreach ($events as $event)
                <tr>
                    <td><a href="{{ route('events.show', $event) }}"><strong>{{ $event->title }}</strong></a></td>
                    <td data-label="Date" class="num">{{ $event->start_date->format('j M Y, g:i A') }}</td>
                    <td data-label="Status"><x-status :value="$event->status"/></td>
                    <td data-label="Price" class="num">{{ $event->priceLabel() }}</td>
                    <td data-label="Tickets sold" class="num">{{ $event->ticketsSold() }} of {{ $event->capacity }}</td>
                    <td class="act">@can('update', $event)<a class="btn line small" href="{{ route('events.edit', $event) }}">Edit<span class="sr"> {{ $event->title }}</span></a>@endcan</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <x-pages :list="$events"/>
    @endif
</div>
@endsection
