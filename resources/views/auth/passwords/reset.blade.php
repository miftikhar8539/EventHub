@extends('layouts.app')
@section('title', 'New password')
@section('noindex', '1')

@section('content')
<div class="auth">
    <div class="box">
        <h1 class="title">New password</h1>
        <form method="post" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-field name="email" label="Email" type="email" :value="$email" required autocomplete="email"/>
            <x-field name="password" label="New password" type="password" required autocomplete="new-password" minlength="8" hint="At least 8 characters with a letter and a number."/>
            <x-field name="password_confirmation" label="New password again" type="password" required autocomplete="new-password"/>
            <button class="btn wide">Save password</button>
        </form>
    </div>
    <div class="art" aria-hidden="true"><p class="big">Back in a minute</p></div>
</div>
@endsection
