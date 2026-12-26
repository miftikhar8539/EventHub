@extends('layouts.app')
@section('title', 'Log in')
@section('noindex', '1')

@section('content')
<div class="auth">
    <div class="box">
        <h1 class="title">Log in</h1>
        <form method="post" action="{{ route('login') }}">
            @csrf
            <x-field name="email" label="Email" type="email" required autocomplete="email" autofocus/>
            <x-field name="password" label="Password" type="password" required autocomplete="current-password"/>
            <label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Keep me logged in</label>
            <button class="btn wide">Log in</button>
        </form>
        <p style="margin-top:1.25rem">New here? <a href="{{ route('register') }}">Create an account</a>
            @unless (config('eventhub.demo'))<br><a href="{{ route('password.request') }}">I forgot my password</a>@endunless</p>
        @if (config('eventhub.demo') && config('eventhub.demo_password'))
            <div class="demo">
                <p><strong>Look around with a demo account</strong></p>
                <div class="acts">
                    <button class="btn line small" type="button" data-fill="organiser@eventhub.test" data-pass="{{ config('eventhub.demo_password') }}">As organiser</button>
                    <button class="btn line small" type="button" data-fill="guest@eventhub.test" data-pass="{{ config('eventhub.demo_password') }}">As attendee</button>
                </div>
            </div>
        @endif
    </div>
    <div class="art" aria-hidden="true"><p class="big">Your seat is one step away</p></div>
</div>
@endsection
