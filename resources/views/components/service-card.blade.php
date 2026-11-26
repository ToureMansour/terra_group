@props(['service', 'number' => null, 'showDepartment' => false])

<article class="prestation-card reveal">
    <div class="prestation-head">
        @if($number)
            <span class="prestation-num">{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
        @endif
        @if($showDepartment && $service->category?->department)
            <span class="prestation-dept">{{ $service->category->department->localized('name') }}</span>
        @elseif($service->category)
            <span class="prestation-dept">{{ $service->category->localized('name') }}</span>
        @endif
    </div>
    <h3>{{ $service->localized('title') }}</h3>
    @if($service->localized('description'))
        <p>{{ excerpt_text($service->localized('description'), 170) }}</p>
    @endif
</article>
