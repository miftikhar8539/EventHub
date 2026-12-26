@props(['value'])
<span class="tag {{ ['Confirmed' => 'good', 'Cancelled' => 'bad'][$value] ?? '' }}">{{ $value }}</span>
