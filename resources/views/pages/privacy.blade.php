@extends('layouts.app')
@section('title', 'Privacy')
@section('description', 'What EventHub stores about you and how to have it removed.')

@section('content')
<div class="pagehead"><div class="wrap"><h1 class="title">Privacy</h1></div></div>
<div class="wrap section" style="padding-top:2.5rem">
    <div style="max-width:66ch;display:grid;gap:1.75rem">
        <div><h2 class="sub">What is stored</h2><p>Your name, email, an encrypted form of your password and your bookings. EventHub never asks for a card, because payment is only simulated.</p></div>
        <div><h2 class="sub">Cookies</h2><p>Two cookies keep you logged in and protect the forms. There are no advertising or tracking cookies.</p></div>
        <div><h2 class="sub">Who sees it</h2><p>Admins of this site see accounts and bookings. Nothing is sold or passed on.</p></div>
        <div><h2 class="sub">Have it removed</h2><p>Write to <a href="mailto:muhammadiftikhar.web@gmail.com">muhammadiftikhar.web@gmail.com</a> from the email of your account and it will be deleted.</p></div>
    </div>
</div>
@endsection
