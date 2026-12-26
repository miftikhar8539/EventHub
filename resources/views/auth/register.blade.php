@extends('layouts.app')
@section('title', 'Create account')
@section('noindex', '1')

@section('content')
<div class="auth">
    <div class="box">
        <h1 class="title">Create account</h1>
        <form method="post" action="{{ route('register') }}">
            @csrf
            @php $as = old('role', request('as') === 'organiser' ? 'organiser' : 'attendee'); @endphp
            <fieldset class="pick">
                <legend>I want to</legend>
                <label><input type="radio" name="role" value="attendee" @checked($as === 'attendee')><strong>Book tickets</strong><span>Ready right away</span></label>
                <label><input type="radio" name="role" value="organiser" @checked($as === 'organiser')><strong>Run events</strong><span>An admin approves you first</span></label>
            </fieldset>
            @error('role')<p class="error">{{ $message }}</p>@enderror
            <x-field name="name" label="Name" required autocomplete="name" maxlength="120"/>
            <x-field name="email" label="Email" type="email" required autocomplete="email"/>
            <x-field name="password" label="Password" type="password" required autocomplete="new-password" minlength="8" hint="At least 8 characters with a letter and a number."/>
            <x-field name="password_confirmation" label="Password again" type="password" required autocomplete="new-password"/>
            <button class="btn wide">Create account</button>
        </form>
        <p style="margin-top:1.25rem">Have an account? <a href="{{ route('login') }}">Log in</a></p>
    </div>
    <div class="art" aria-hidden="true"><p class="big">Book seats or fill them</p></div>
</div>
@endsection
