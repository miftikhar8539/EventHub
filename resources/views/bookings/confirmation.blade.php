@extends('layouts.app')

@section('title', 'Booking Confirmation')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <i class="fas fa-check-circle fa-3x"></i>
                    <h3 class="mt-2">Booking Confirmed!</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h5>Your Booking Reference</h5>
                        <h2 class="text-primary">{{ $booking->reference }}</h2>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <strong>Event:</strong> {{ $booking->event->title }}
                        </div>
                        <div class="col-md-6">
                            <strong>Date:</strong> {{ $booking->event->start_date->format('M d, Y') }}
                        </div>
                        <div class="col-md-6">
                            <strong>Location:</strong> {{ $booking->event->location }}
                        </div>
                        <div class="col-md-6">
                            <strong>Amount Paid:</strong> ${{ number_format($booking->amount, 2) }}
                        </div>
                        <div class="col-md-6">
                            <strong>Status:</strong>
                            <span class="badge bg-{{ $booking->status === 'Confirmed' ? 'success' : 'danger' }}">
                                {{ $booking->status }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <strong>Payment:</strong>
                            <span class="badge bg-{{ $booking->paid ? 'success' : 'warning' }}">
                                {{ $booking->paid ? 'Paid' : 'Pending' }}
                            </span>
                        </div>
                    </div>

                    <hr>

                    <div class="text-center">
                        <a href="{{ route('events.show', $booking->event) }}" class="btn btn-primary">
                            <i class="fas fa-calendar-alt"></i> View Event
                        </a>
                        <a href="{{ route('bookings.my') }}" class="btn btn-info">
                            <i class="fas fa-list"></i> My Bookings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection