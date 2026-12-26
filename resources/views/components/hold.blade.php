@props(['action', 'label', 'ask', 'method' => 'DELETE'])
<form action="{{ $action }}" method="post">
    @csrf @method($method)
    <button {{ $attributes->class('btn small hold') }} data-ask="{{ $ask }}" title="Hold the button to confirm"><span>{{ $label }}</span></button>
</form>
