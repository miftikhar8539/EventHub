@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero / Landing Section -->
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold">Discover Amazing Events</h1>
        <p class="lead">Find and book events that match your interests</p>
        @guest
        <a href="{{ route('register') }}" class="btn btn-light btn-lg mt-3">
            <i class="fas fa-user-plus"></i> Join Now
        </a>
        @endguest
    </div>
</div>

<div class="container">
    <!-- RECENT CONFIRMED EVENTS (Landing Page - 2 events) -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">
                <i class="fas fa-clock"></i> Recent Events
            </h2>
            <a href="{{ route('events.index') }}" class="btn btn-outline-primary">
                View All Events <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        @if($recentEvents->count() > 0)
        <div class="row g-4">
            @foreach($recentEvents as $event)
            <div class="col-md-6">
                <div class="card event-card h-100">
                    @if($event->image)
                    <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 250px;">
                    @else
                    <div class="bg-primary text-white text-center py-5" style="height: 250px;">
                        <i class="fas fa-calendar-alt fa-4x"></i>
                        <h4 class="mt-3">{{ $event->title }}</h4>
                    </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $event->title }}</h5>
                        <p class="card-text text-muted">
                            <i class="fas fa-calendar-day"></i> {{ $event->start_date->format('M d, Y') }}
                            <br>
                            <i class="fas fa-map-marker-alt"></i> {{ $event->location }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-success">
                                <i class="fas fa-tag"></i> ${{ number_format($event->price, 2) }}
                            </span>

                            @if($event->isFull())
                                <span class="badge bg-danger">
                                    <i class="fas fa-times-circle"></i> Sold Out
                                </span>
                            @else
                                <span class="badge bg-primary">
                                    <i class="fas fa-users"></i> {{ $event->availableSpots() }} spots left
                                </span>
                            @endif

                            @auth
                            @if(auth()->user()->isAttendee())
                            <a href="{{ route('bookings.create', $event) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-ticket-alt"></i> Buy Ticket
                            </a>
                            @else
                            <a href="{{ route('events.show', $event) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i> View Details
                            </a>
                            @endif
                            @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-sign-in-alt"></i> Login to Buy
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-4">
            <p class="text-muted">No recent events available. Check back soon!</p>
        </div>
        @endif
    </div>
</div>
@endsection