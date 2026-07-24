@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-tachometer-alt"></i> Dashboard</h4>
                </div>
                <div class="card-body">
                    <h5>Welcome, {{ auth()->user()->name }}!</h5>
                    <p class="text-muted">You are logged in as <strong>{{ ucfirst(auth()->user()->role) }}</strong></p>

                    <!-- ========== STAT CARDS ========== -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5><i class="fas fa-calendar-alt"></i> Total Events</h5>
                                    <h2>{{ \App\Models\Event::count() }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5><i class="fas fa-users"></i> Total Users</h5>
                                    <h2>{{ \App\Models\User::count() }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5><i class="fas fa-ticket-alt"></i> Total Bookings</h5>
                                    <h2>{{ \App\Models\Booking::count() }}</h2>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5><i class="fas fa-dollar-sign"></i> Total Revenue</h5>
                                    <h2>${{ number_format(\App\Models\Booking::sum('amount'), 2) }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========== PENDING ORGANISER APPROVALS ========== -->
                    @php
                    $pendingOrganisers = \App\Models\User::where('role', 'organiser')
                    ->where('is_approved', false)
                    ->get();
                    @endphp

                    @if($pendingOrganisers->count() > 0)
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card border-warning">
                                <div class="card-header bg-warning">
                                    <h5 class="mb-0">
                                        <i class="fas fa-user-clock"></i>
                                        Pending Organiser Approvals
                                        <span class="badge bg-danger">{{ $pendingOrganisers->count() }}</span>
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Registered</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($pendingOrganisers as $index => $organiser)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $organiser->name }}</td>
                                                    <td>{{ $organiser->email }}</td>
                                                    <td>{{ $organiser->created_at->diffForHumans() }}</td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <!-- Approve Button -->
                                                            <form action="{{ route('admin.approve-organiser', $organiser) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit" class="btn btn-success">
                                                                    <i class="fas fa-check"></i> Approve
                                                                </button>
                                                            </form>
                                                            <!-- Reject Button -->
                                                            <form action="{{ route('admin.reject-organiser', $organiser) }}" method="POST" onsubmit="return confirm('Are you sure? This will delete the account.')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="fas fa-times"></i> Reject
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> No pending organiser approvals. All organisers are approved!
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- ========== RECENT BOOKINGS ========== -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">
                                    <h5 class="mb-0"><i class="fas fa-list"></i> Recent Bookings</h5>
                                </div>
                                <div class="card-body">
                                    @php
                                    $recentBookings = \App\Models\Booking::with('user', 'event')
                                    ->latest()
                                    ->take(5)
                                    ->get();
                                    @endphp

                                    @if($recentBookings->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Reference</th>
                                                    <th>Attendee</th>
                                                    <th>Event</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($recentBookings as $booking)
                                                <tr>
                                                    <td><strong>{{ $booking->reference }}</strong></td>
                                                    <td>{{ $booking->user->name }}</td>
                                                    <td>{{ Str::limit($booking->event->title, 20) }}</td>
                                                    <td>${{ number_format($booking->amount, 2) }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $booking->status === 'Confirmed' ? 'success' : 'danger' }}">
                                                            {{ $booking->status }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @else
                                    <p class="text-muted">No bookings yet.</p>
                                    @endif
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