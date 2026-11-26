@props(['member', 'showDepartment' => true])

<article class="member-card reveal">
    <div class="member-portrait">
        @if($member->photo)
            <img src="{{ image_url($member->photo) }}" alt="{{ $member->name ?: $member->localized('role') }}" loading="lazy">
        @else
            <span class="member-avatar" aria-hidden="true">{{ $member->initials }}</span>
        @endif
    </div>
    <div class="member-body">
        <h3>{{ $member->name ?: $member->localized('role') }}</h3>
        <p class="member-role">{{ $member->localized('role') }}</p>
        @if($showDepartment && $member->department)
            <span class="member-dept">{{ $member->department->localized('name') }}</span>
        @endif
        @if($member->localized('bio'))
            <p class="member-bio">{{ excerpt_text($member->localized('bio'), 140) }}</p>
        @endif
    </div>
</article>
