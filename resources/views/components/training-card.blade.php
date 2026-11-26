@props(['training'])

<article class="training-card reveal">
    <a class="training-media" href="{{ localized_route('trainings.show', ['training' => $training]) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ image_url($training->image, '/images/photo-training.jpg') }}" alt="" loading="lazy">
        @if($training->category)
            <span class="training-chip">{{ $training->category->localized('name') }}</span>
        @endif
    </a>
    <div class="training-body">
        @if($training->department)
            <span class="training-dept">{{ $training->department->localized('name') }}</span>
        @endif
        <h3>
            <a href="{{ localized_route('trainings.show', ['training' => $training]) }}" class="card-link">{{ $training->localized('title') }}</a>
        </h3>
        <p>{{ excerpt_text($training->localized('description'), 110) }}</p>
        <a class="link-arrow" href="{{ localized_route('trainings.show', ['training' => $training]) }}">{{ __('site.trainings.view_program') }}
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </div>
</article>
