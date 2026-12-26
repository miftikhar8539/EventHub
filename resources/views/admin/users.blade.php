@extends('layouts.app')
@section('title', 'People')
@section('noindex', '1')

@section('content')
<div class="pagehead"><div class="wrap"><h1 class="title">People</h1></div></div>
<div class="wrap section" style="padding-top:2.5rem">
    <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Events</th><th>Bookings</th><th><span class="sr">Actions</span></th></tr></thead>
        <tbody>
        @foreach ($users as $person)
            <tr>
                <td><strong>{{ $person->name }}</strong></td>
                <td data-label="Email">{{ $person->email }}</td>
                <td data-label="Role">{{ ucfirst($person->role) }}{{ $person->isPendingOrganiser() ? ', waiting' : '' }}</td>
                <td data-label="Events" class="num">{{ $person->events_count }}</td>
                <td data-label="Bookings" class="num">{{ $person->bookings_count }}</td>
                <td class="act">
                    @unless ($person->isAdmin() || $person->isPendingOrganiser())
                        @php $to = $person->isAttendee() ? 'organiser' : 'attendee'; @endphp
                        <form action="{{ route('admin.users.role', $person) }}" method="post">@csrf @method('PUT')
                            <input type="hidden" name="role" value="{{ $to }}"><button class="btn line small">Make {{ $to }}</button></form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <x-pages :list="$users"/>
</div>
@endsection
