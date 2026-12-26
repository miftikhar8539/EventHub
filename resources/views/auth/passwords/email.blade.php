@extends('layouts.app')
@section('title', 'Reset password')
@section('noindex', '1')

@section('content')
<div class="auth">
    <div class="box">
        <h1 class="title">Reset password</h1>
        <form method="post" action="{{ route('password.email') }}">
            @csrf
            <x-field name="email" label="Email of your account" type="email" required autocomplete="email" autofocus/>
            <button class="btn wide">Send the link</button>
        </form>
    </div>
    <div class="art" aria-hidden="true"><p class="big">Back in a minute</p></div>
</div>
@endsection
