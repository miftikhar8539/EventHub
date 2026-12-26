@props(['event'])
@php
    // Same event, same poster: the id decides the angle and the side.
    $n = (int) $event->id;
    $turn = ($n * 67) % 360;
    $x = 380 + ($n * 53) % 300;
    $flip = $n % 2;
@endphp
<div {{ $attributes->class('poster') }}>
    @if ($event->image)
        <img src="{{ asset('storage/'.$event->image) }}" alt="{{ $event->title }}" width="1200" height="675">
    @else
        <svg viewBox="0 0 800 450" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <path fill="#1c2e6e" d="M0 0h800v450H0z"/>
            <path fill="#a3262a" d="{{ $flip ? 'M0 0h800v90L0 330z' : 'M0 0h800v300L0 110z' }}"/>
            <path fill="#fff" d="{{ $flip ? 'M0 330 800 90v9L0 339z' : 'M0 110 800 300v9L0 119z' }}"/>
            <g transform="translate({{ $x }} 225) rotate({{ $turn }})" fill="none" pathLength="100">
                <circle r="196" stroke="#fbf6ee" stroke-width="3"/>
                <circle r="164" stroke="#171226" stroke-width="42" pathLength="100" stroke-dasharray="86 14"/>
                <circle r="112" stroke="#fbf6ee" stroke-width="34" pathLength="100" stroke-dasharray="80 20" stroke-dashoffset="50"/>
                <circle r="66" stroke="{{ $flip ? '#a3262a' : '#1c2e6e' }}" stroke-width="30"/>
            </g>
            <path transform="translate({{ $x }} 225)" stroke="#fbf6ee" stroke-width="13" stroke-linecap="round" d="M0-26v52M-26 0h52"/>
        </svg>
    @endif
</div>
