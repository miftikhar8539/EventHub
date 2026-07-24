@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                @if($event->image)
                <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 400px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h1 class="card-title">{{ $event->title }}</h1>
                    <span class="badge bg-{{ $event->status === 'Confirmed' ? 'success' : ($event->status === 'Draft' ? 'warning' : 'danger') }} mb-3">
                        {{ $event->status }}
                    </span>
                    <p class="card-text">{{ $event->description }}</p>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-calendar-day"></i> Start Date</h6>
                            <p>{{ $event->start_date->format('F d, Y') }}</p>
                            <h6><i class="fas fa-clock"></i> Time</h6>
                            <p>{{ $event->start_date->format('h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-map-marker-alt"></i> Location</h6>
                            <p>{{ $event->location }}</p>
                            <h6><i class="fas fa-tag"></i> Price</h6>
                            <p>${{ number_format($event->price, 2) }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-users"></i> Capacity</h6>
                            <p>{{ $event->capacity }} people</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-user-check"></i> Available Spots</h6>
                            <p>{{ $event->availableSpots() }}</p>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <a href="{{ route('events.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Events
                        </a>

                        @auth
                        @if(auth()->id() == $event->user_id || auth()->user()->isAdmin())
                        <a href="{{ route('events.edit', $event) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                        @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <div <!-- Book Now Section -->
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-ticket-alt"></i> Book Now</h5>
                    </div>
                    <div class="card-body">
                        @if($event->status != 'Confirmed')
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> This event is not available for booking.
                        </div>
                        @elseif($event->isFull())
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle"></i> Sold Out!
                        </div>
                        @else
                        <p class="text-center">
                            <span class="display-6">${{ number_format($event->price, 2) }}</span>
                            <br>
                            <small class="text-muted">per person</small>
                        </p>
                        <p class="text-center">
                            <i class="fas fa-user-check"></i> {{ $event->availableSpots() }} spots available
                        </p>

                        @guest
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Please <a href="{{ route('login') }}">login</a> to book this event.
                        </div>
                        @else
                        @if(auth()->user()->isAttendee())
                        <a href="{{ route('bookings.create', $event) }}" class="btn btn-primary w-100">
                            <i class="fas fa-ticket-alt"></i> Book Now
                        </a>
                        @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Only attendees can book events.
                        </div>
                        @endif
                        @endguest
                        @endif
                    </div>
                </div>
            </div>