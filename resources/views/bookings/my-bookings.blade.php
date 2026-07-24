@extends('layouts.app')

@section('title', 'My Bookings')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4"><i class="fas fa-ticket-alt"></i> My Bookings</h1>

    @if($bookings->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Reference</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $index => $booking)
                <tr>
                    <td>{{ $bookings->firstItem() + $index }}</td>
                    <td><strong>{{ $booking->reference }}</strong></td>
                    <td>{{ Str::limit($booking->event->title, 25) }}</td>
                    <td>{{ $booking->event->start_date->format('M d, Y') }}</td>
                    <td>${{ number_format($booking->amount, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $booking->status === 'Confirmed' ? 'success' : ($booking->status === 'Cancelled' ? 'danger' : 'warning') }}">
                            {{ $booking->status }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $booking->paid ? 'success' : 'warning' }}">
                            {{ $booking->paid ? 'Paid' : 'Pending' }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('bookings.confirmation', $booking) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($booking->status === 'Confirmed')
                            <form action="{{ route('bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this booking?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $bookings->links() }}
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-ticket-alt fa-5x text-muted mb-3"></i>
        <h3>No Bookings Yet</h3>
        <p class="text-muted">Browse events and book your first ticket!</p>
        <a href="{{ route('events.index') }}" class="btn btn-primary">
            <i class="fas fa-calendar-alt"></i> Browse Events
        </a>
    </div>
    @endif
</div>
@endsection