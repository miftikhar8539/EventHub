@extends('layouts.app')

@section('title', 'All Events')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">
            <i class="fas fa-calendar-alt"></i> All Events
        </h1>
        @auth
        @if(auth()->user()->isOrganiser() || auth()->user()->isAdmin())
        <a href="{{ route('events.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Create Event
        </a>
        @endif
        @endauth
    </div>

    <!-- FILTER SECTION -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('events.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>
                        <option value="Technology" {{ request('category') == 'Technology' ? 'selected' : '' }}>Technology</option>
                        <option value="Music" {{ request('category') == 'Music' ? 'selected' : '' }}>Music</option>
                        <option value="Business" {{ request('category') == 'Business' ? 'selected' : '' }}>Business</option>
                        <option value="Art" {{ request('category') == 'Art' ? 'selected' : '' }}>Art</option>
                        <option value="Sports" {{ request('category') == 'Sports' ? 'selected' : '' }}>Sports</option>
                        <option value="Food" {{ request('category') == 'Food' ? 'selected' : '' }}>Food</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Location</label>
                    <input type="text" name="location" class="form-control" placeholder="City or venue" value="{{ request('location') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="d-grid gap-2 w-100">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('events.index') }}" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($events->count() > 0)
    <div class="row g-4">
        @foreach($events as $event)
        <div class="col-md-6 col-lg-4">
            <div class="card event-card">
                @if($event->image)
                <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 200px; object-fit: cover;">
                @else
                <div class="bg-secondary text-white text-center py-4" style="height: 200px;">
                    <i class="fas fa-calendar-alt fa-3x"></i>
                </div>
                @endif
                <div class="card-body">
                    <span class="badge bg-{{ $event->status === 'Confirmed' ? 'success' : ($event->status === 'Draft' ? 'warning' : 'danger') }} badge-status">
                        {{ $event->status }}
                    </span>
                    <h5 class="card-title">{{ Str::limit($event->title, 30) }}</h5>
                    <p class="card-text text-muted small">
                        <i class="fas fa-map-marker-alt"></i> {{ $event->location }}
                        <br>
                        <i class="fas fa-calendar-day"></i> {{ $event->start_date->format('M d, Y') }}
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        @if($event->isFull())
                        <span class="badge bg-danger">
                            <i class="fas fa-times-circle"></i> Sold Out
                        </span>
                        @else
                        <span class="badge bg-primary">
                            <i class="fas fa-users"></i> {{ $event->availableSpots() }} spots left
                        </span>
                        @endif
                        <span class="badge bg-success">
                            ${{ number_format($event->price, 2) }}
                        </span>
                    </div>
                    <a href="{{ route('events.show', $event) }}" class="btn btn-primary w-100 mt-3">
                        <i class="fas fa-eye"></i> View Details
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $events->links() }}
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-calendar-times fa-5x text-muted mb-3"></i>
        <h3>No Events Found</h3>
        <p class="text-muted">Check back later for upcoming events!</p>
        @auth
        @if(auth()->user()->isOrganiser() || auth()->user()->isAdmin())
        <a href="{{ route('events.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Create First Event
        </a>
        @endif
        @endauth
    </div>
    @endif
</div>
@endsection