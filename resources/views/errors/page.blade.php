@extends('layouts.plain')
@section('title', $title)
@section('content')
<section class="hero"><div class="wrap" style="grid-template-columns:1fr;min-height:100svh"><div>
    <h1 class="big" style="font-size:clamp(2.5rem,7vw,5.5rem);max-width:16ch">{{ $title }}</h1>
    <p>{{ $text }}</p>
    <div class="acts"><a class="btn light" href="/events">See all events</a></div>
    <p class="num" style="margin:2.5rem 0 0">Code {{ $code }}</p>
</div></div></section>
@endsection
