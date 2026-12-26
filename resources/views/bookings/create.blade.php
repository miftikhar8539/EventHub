@extends('layouts.app')
@section('title', 'Book '.$event->title)
@section('noindex', '1')

@section('content')
<div class="pagehead"><div class="wrap"><div><h1 class="title">{{ $event->title }}</h1><p>{{ $event->start_date->format('l, j F Y, g:i A') }}, {{ $event->location }}</p></div></div></div>
<div class="wrap section" style="padding-top:2.5rem">
    <form class="form" style="max-width:30rem" method="post" action="{{ route('bookings.store', $event) }}">
        @csrf
        <div class="field">
            <label for="quantity">Tickets</label>
            <div class="count">
                <button type="button" aria-label="One ticket less">&minus;</button>
                <input id="quantity" name="quantity" type="number" inputmode="numeric" min="1" max="{{ $max }}" value="{{ old('quantity', 1) }}" required @error('quantity') aria-invalid="true" aria-describedby="quantity-error" @enderror>
                <button type="button" aria-label="One ticket more">+</button>
            </div>
            <p class="hint">{{ number_format($event->availableSpots()) }} seats left, up to {{ $max }} in one booking.</p>
            @error('quantity')<p class="error" id="quantity-error">{{ $message }}</p>@enderror
        </div>
        <div class="total"><span>{{ $event->priceLabel() }}{{ $event->isFree() ? '' : ' per person' }}</span><strong class="price num" data-total="{{ (float) $event->price }}" data-currency="{{ config('eventhub.currency') }}" aria-live="polite">{{ $event->priceLabel() }}</strong></div>
        @unless ($event->isFree())<p class="note" style="margin-bottom:1.5rem">Payment is simulated in this project. You are never asked for a card and no money is taken.</p>@endunless
        <button class="btn wide">Confirm booking</button>
        <p class="muted" style="margin-top:1rem">You can cancel until {{ config('eventhub.cancel_hours') }} hours before the start.</p>
    </form>
</div>
@endsection
