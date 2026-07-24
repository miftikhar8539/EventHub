@extends('layouts.app')

@section('title', 'Book Event')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-ticket-alt"></i> Book Event</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>{{ $event->title }}</h5>
                            <p class="text-muted">
                                <i class="fas fa-map-marker-alt"></i> {{ $event->location }}
                            </p>
                            <p>
                                <i class="fas fa-calendar-day"></i> {{ $event->start_date->format('M d, Y') }}
                                <br>
                                <i class="fas fa-clock"></i> {{ $event->start_date->format('h:i A') }}
                            </p>
                            <p>
                                <span class="badge bg-primary">
                                    <i class="fas fa-users"></i> {{ $event->availableSpots() }} spots available
                                </span>
                                <span class="badge bg-success">
                                    <i class="fas fa-tag"></i> ${{ number_format($event->price, 2) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h3>${{ number_format($event->price, 2) }}</h3>
                                    <p class="text-muted">Total Amount</p>

                                    <form action="{{ route('bookings.store', $event) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label">Number of Tickets</label>
                                            <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $event->availableSpots() }}" required>
                                        </div>

                                        @if($event->price > 0)
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> Payment simulation - dummy payment
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Card Number (Dummy)</label>
                                            <input type="text" class="form-control" value="4242 4242 4242 4242" disabled>
                                        </div>
                                        <div class="row">
                                            <div class="col-6">
                                                <label class="form-label">Expiry</label>
                                                <input type="text" class="form-control" value="12/26" disabled>
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label">CVV</label>
                                                <input type="text" class="form-control" value="123" disabled>
                                            </div>
                                        </div>
                                        @endif

                                        <button type="submit" class="btn btn-success w-100 mt-3">
                                            <i class="fas fa-check-circle"></i> Confirm Booking
                                        </button>
                                        <a href="{{ route('events.show', $event) }}" class="btn btn-secondary w-100 mt-2">
                                            <i class="fas fa-times"></i> Cancel
                                        </a>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection