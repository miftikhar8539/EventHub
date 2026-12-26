@php
    $asset = fn (string $file) => asset("assets/{$file}").'?v='.substr(md5_file(public_path("assets/{$file}")), 0, 8);
    $user = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | EventHub @else EventHub: book seats for events near you @endif</title>
    <meta name="description" content="@yield('description', 'Browse upcoming events, see how many seats are left and book your tickets in a minute.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    @hasSection('noindex')<meta name="robots" content="noindex">@endif
    <meta property="og:site_name" content="EventHub">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'EventHub: book seats for events near you')">
    <meta property="og:description" content="@yield('description', 'Browse upcoming events, see how many seats are left and book your tickets in a minute.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('assets/og.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#1c2e6e">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('assets/fonts/anton.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ $asset('app.css') }}">
    <script src="{{ $asset('app.js') }}" defer></script>
    @stack('head')
</head>
<body class="@yield('body')">
    <a class="skip" href="#main">Skip to content</a>
    @if (config('eventhub.demo'))
        <p class="demoline noprint">Demo site with sample events. No money is taken.</p>
    @endif

    <header class="head">
        <div class="wrap">
            <a class="mark" href="{{ route('home') }}">EventHub</a>
            <button class="burger" type="button" aria-expanded="false" aria-controls="nav" aria-label="Menu"><span></span><span></span></button>
            <nav class="nav" id="nav" aria-label="Main">
                <a href="{{ route('events.index') }}" @if (request()->routeIs('events.index', 'events.show')) aria-current="page" @endif>Events</a>
                @auth
                    @if ($user->isAttendee())
                        <a href="{{ route('bookings.my') }}" @if (request()->routeIs('bookings.*')) aria-current="page" @endif>My tickets</a>
                    @else
                        <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
                    @endif
                    @if ($user->canManageEvents())
                        <a href="{{ route('events.my') }}" @if (request()->routeIs('events.my', 'events.edit', 'events.create')) aria-current="page" @endif>My events</a>
                    @endif
                    @can('admin')
                        <a href="{{ route('admin.users') }}" @if (request()->routeIs('admin.*')) aria-current="page" @endif>People</a>
                    @endcan
                    <form action="{{ route('logout') }}" method="post">@csrf<button class="plain">Log out</button></form>
                @else
                    <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Log in</a>
                    <a class="btn small" href="{{ route('register') }}">Create account</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="main">@yield('content')</main>

    <footer class="foot">
        <div class="strip" aria-hidden="true"></div>
        <div class="wrap">
            <a class="mark" href="{{ route('home') }}">EventHub</a>
            <nav aria-label="Footer">
                <a href="{{ route('events.index') }}">Events</a>
                <a href="{{ route('privacy') }}">Privacy</a>
                <a href="https://github.com/miftikhar8539/EventHub">Source code</a>
            </nav>
            <p>Built by <a href="https://muhammad-iftikhar.vercel.app">Muhammad Iftikhar</a></p>
        </div>
    </footer>

    <div class="toasts" role="status">
        @foreach (['success' => '', 'status' => '', 'error' => 'bad'] as $key => $class)
            @if (session($key))
                <div class="toast {{ $class }}"><p>{{ session($key) }}</p><button type="button">Close</button></div>
            @endif
        @endforeach
    </div>
</body>
</html>
