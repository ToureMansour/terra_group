@php($type = $type ?? 'text')
@php($isFull = $full ?? false)
<div class="field {{ $isFull ? 'full' : '' }}">
    <label for="{{ $name }}">{{ $label }}</label>
    @if($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows ?? 3 }}">{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}">
    @endif
</div>
