@props(['event'])
<li>
    <a class="row" href="{{ route('events.show', $event) }}">
        <time class="num" datetime="{{ $event->start_date->toIso8601String() }}">
            <span class="day">{{ $event->start_date->format('d') }}</span>
            <span class="mon">{{ $event->start_date->format('M, D') }}</span>
        </time>
        <div>
            <h3 class="sub">{{ $event->title }}</h3>
            <p class="meta">{{ $event->start_date->format('g:i A') }}, {{ $event->location }}</p>
        </div>
        <div class="seats meta num">
            {{ $event->isFull() ? 'Sold out' : number_format($event->availableSpots()).' of '.number_format($event->capacity).' left' }}
            <i style="--sold:{{ round($event->ticketsSold() / $event->capacity * 100) }}%"></i>
        </div>
        <span class="price end num">{{ $event->priceLabel() }}</span>
    </a>
</li>
