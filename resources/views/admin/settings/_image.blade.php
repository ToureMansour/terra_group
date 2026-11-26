<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    @if($value)
        <img src="{{ image_url($value, '/images/placeholder.svg') }}" alt="" style="max-width:180px;border-radius:12px;margin-bottom:8px">
    @endif
    <input id="{{ $name }}" name="{{ $name }}" type="file" accept="image/jpeg,image/png,image/webp">
</div>
