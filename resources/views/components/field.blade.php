@props(['name', 'label', 'hint' => null, 'type' => 'text', 'value' => null])
@php $bad = $errors->has($name); @endphp
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" @if ($bad) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @unless (in_array($type, ['password', 'file'])) value="{{ old($name, $value) }}" @endunless @if ($bad) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif {{ $attributes }}>
    @endif
    @if ($hint)<p class="hint">{{ $hint }}</p>@endif
    @error($name)<p class="error" id="{{ $name }}-error">{{ $message }}</p>@enderror
</div>
