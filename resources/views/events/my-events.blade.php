@extends('layouts.app')

@section('title', 'My Events')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold"><i class="fas fa-list"></i> My Events</h1>
        <a href="{{ route('events.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Create New Event
        </a>
    </div>

    @if($events->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Price</th>
                        <th>Bookings</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $index => $event)
                        <tr>
                            <td>{{ $events->firstItem() + $index }}</td>
                            <td>{{ Str::limit($event->title, 25) }}</td>
                            <td>{{ $event->start_date->format('M d, Y') }}</td>
                            <td>{{ Str::limit($event->location, 15) }}</td>
                            <td>
                                <span class="badge bg-{{ $event->status === 'Confirmed' ? 'success' : ($event->status === 'Draft' ? 'warning' : 'danger') }}">
                                    {{ $event->status }}
                                </span>
                            </td>
                            <td>${{ number_format($event->price, 2) }}</td>
                            <td>{{ $event->bookings()->count() }}/{{ $event->capacity }}</td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('events.show', $event) }}" class="btn btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('events.edit', $event) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $events->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-5x text-muted mb-3"></i>
            <h3>No Events Created Yet</h3>
            <p class="text-muted">Start by creating your first event!</p>
            <a href="{{ route('events.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Create Event
            </a>
        </div>
    @endif
</div>
@endsection