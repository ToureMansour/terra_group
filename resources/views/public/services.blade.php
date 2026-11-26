@extends('layouts.public')

@section('meta_title', __('site.meta.services_title').' — '.setting('seo_title_suffix', 'TERRA Group'))
@section('meta_description', __('site.meta.services_description'))

@section('content')
    <section class="page-hero">
        <div class="container reveal">
            <div class="breadcrumb"><a href="{{ localized_route('home') }}">{{ __('site.nav.home') }}</a><span>/</span><span>{{ __('site.nav.services') }}</span></div>
            <span class="eyebrow">{{ __('site.services.eyebrow') }}</span>
            <h1>{{ __('site.services.title') }}</h1>
            <p class="lead">{{ __('site.services.lead') }}</p>
        </div>
    </section>

    <section class="section-tight section-cream">
        <div class="container">
            <div class="catalog-head">
                <h3>{{ __('site.services.filter_title') }}</h3>
                <div class="filter-bar">
                    <a href="{{ localized_route('services') }}" class="{{ ! $selectedDepartment ? 'active' : '' }}">{{ __('site.services.all_departments') }}</a>
                    @foreach($allDepartments as $department)
                        <a href="{{ localized_route('services', ['department' => $department->slug]) }}" class="{{ $selectedDepartment === $department->slug ? 'active' : '' }}">{{ $department->localized('name') }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @forelse($departments as $department)
                @php($departmentServices = $department->serviceCategories->flatMap(fn ($category) => $category->services->each->setRelation('category', $category)))
                <section class="dept-block {{ $loop->even ? 'dept-block--reverse' : '' }}" id="{{ $department->slug }}">
                    <aside class="dept-aside reveal">
                        <figure class="dept-media">
                            <img src="{{ image_url($department->image, '/images/placeholder.svg') }}" alt="{{ $department->localized('name') }}" loading="lazy">
                            <figcaption>{{ __('site.services.prestations_count', ['count' => $departmentServices->count()]) }}</figcaption>
                        </figure>
                        <span class="eyebrow">{{ __('site.common.department') }}</span>
                        <h2>{{ $department->localized('name') }}</h2>
                        <p>{{ excerpt_text($department->localized('mission'), 200) }}</p>
                        <a class="link-arrow" href="{{ localized_route('contact') }}">{{ __('site.services.request_quote') }}
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </a>
                    </aside>

                    <div class="prestation-grid reveal-stagger">
                        @foreach($departmentServices as $service)
                            <x-service-card :service="$service" :number="$loop->iteration" />
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="empty-state">
                    <p>{{ __('site.services.empty') }}</p>
                </div>
            @endforelse
        </div>
    </section>

    <section class="cta-band">
        <div class="container reveal">
            <span class="eyebrow">{{ __('site.home.cta_eyebrow') }}</span>
            <h2>{{ __('site.home.cta_title') }}</h2>
            <p>{{ __('site.home.cta_text') }}</p>
            <div class="cta-actions">
                <a class="btn btn-gold" href="{{ localized_route('contact') }}">{{ __('site.home.cta_button') }}</a>
            </div>
        </div>
    </section>
@endsection
