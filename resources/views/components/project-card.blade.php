@props(['project', 'featured' => false])

<article class="project-tile {{ $featured ? 'project-tile--featured' : '' }} reveal" tabindex="0">
    <img src="{{ image_url($project->image, '/images/photo-territory.jpg') }}" alt="{{ $project->localized('title') }}" loading="lazy">
    <div class="project-overlay">
        <div class="tag-row">
            @if($project->department)<span class="tag tag-light">{{ $project->department->localized('name') }}</span>@endif
            @if($project->category)<span class="tag gold">{{ $project->category->localized('name') }}</span>@endif
        </div>
        <h3>{{ $project->localized('title') }}</h3>
        <div class="project-details">
            @if($project->localized('description'))
                <p>{{ excerpt_text($project->localized('description'), 150) }}</p>
            @endif
            @if($project->localized('period'))
                <p class="project-period">{{ __('site.projects.period') }} : {{ $project->localized('period') }}</p>
            @endif
        </div>
    </div>
</article>
