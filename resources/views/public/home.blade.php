@extends('layouts.public')

@section('meta_title', setting('organization_name', 'TERRA Group').' — '.setting('seo_title_suffix', 'TERRA Group'))
@section('meta_description', setting('seo_default_description_'.app()->getLocale(), __('site.meta.home_description')))
@section('meta_keywords', setting('seo_keywords_'.app()->getLocale(), ''))

@section('content')
    @php($departmentFallbackImages = ['/images/photo-territory.jpg', '/images/photo-web.jpg', '/images/photo-design.jpg'])
    @php($heroDepartments = $departments->take(3))
    <section class="hero">
        <div class="hero-bg" aria-hidden="true" data-hero-slider>
            @forelse($heroDepartments as $department)
                <div class="hero-slide {{ $loop->first ? 'is-active' : '' }}" data-hero-slide>
                    <img src="{{ image_url($department->image, $departmentFallbackImages[$loop->index % 3]) }}" alt="" @unless($loop->first) loading="lazy" @endunless>
                </div>
            @empty
                <div class="hero-slide is-active">
                    <img src="{{ image_url(setting('home_hero_image'), '/images/photo-territory.jpg') }}" alt="">
                </div>
            @endforelse
        </div>
        <div class="container hero-content reveal reveal-zoom">
            <span class="hero-kicker">{{ __('site.home.hero_kicker') }}</span>
            <h1>{!! nl2br(e(setting('home_hero_title_'.app()->getLocale(), __('site.home.hero_title')))) !!}</h1>
            <p class="lead">{{ setting('home_hero_text_'.app()->getLocale(), __('site.home.hero_text')) }}</p>
            <div class="hero-actions">
                <a class="btn btn-gold" href="{{ localized_route('services') }}">{{ __('site.home.discover_services') }}</a>
                <a class="btn btn-outline" href="{{ localized_route('contact') }}">{{ __('site.home.contact_us') }}</a>
            </div>
        </div>

        @if($heroDepartments->count() > 1)
            <div class="hero-tabs" role="tablist" aria-label="{{ __('site.home.hero_slides_label') }}">
                <div class="container hero-tabs-inner">
                    @foreach($heroDepartments as $department)
                        <button type="button" class="hero-tab {{ $loop->first ? 'is-active' : '' }}" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-hero-tab>
                            <span class="hero-tab-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="hero-tab-name">{{ $department->localized('name') }}</span>
                            <span class="hero-tab-progress" aria-hidden="true"></span>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <section class="section section-ivory">
        <div class="container split">
            <div class="reveal reveal-left">
                <span class="eyebrow">{{ __('site.home.presentation_eyebrow') }}</span>
                <h2>{{ setting('home_presentation_title_'.app()->getLocale(), __('site.home.presentation_title')) }}</h2>
                <p class="lead mt-2">{{ setting('home_presentation_text_'.app()->getLocale(), __('site.home.presentation_text')) }}</p>
                <a class="link-arrow mt-2" href="{{ localized_route('about') }}">{{ __('site.common.learn_more') }}
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
            <div class="split-media reveal reveal-right">
                <div class="media-frame">
                    <img src="{{ image_url(setting('home_presentation_image'), '/images/photo-about.jpg') }}" alt="{{ setting('organization_name', 'TERRA Group') }}">
                    <span class="caption">{{ setting('tagline_'.app()->getLocale(), '') }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-intro reveal">
                <span class="eyebrow">{{ __('site.home.departments_eyebrow') }}</span>
                <div>
                    <h2>{{ __('site.home.departments_title') }}</h2>
                    <p class="lead mt-2">{{ __('site.home.departments_text') }}</p>
                </div>
            </div>

            <div class="expertise-grid reveal-stagger">
                @foreach($departments as $department)
                    <article class="expertise-card {{ $loop->first ? 'expertise-card--wide' : 'expertise-card--half' }} reveal">
                        <div class="expertise-media">
                            <img src="{{ image_url($department->image, $departmentFallbackImages[$loop->index % 3]) }}" alt="{{ $department->localized('name') }}" loading="lazy">
                        </div>
                        <div class="expertise-body">
                            <span class="expertise-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $department->localized('name') }}</h3>
                            <p>{{ excerpt_text($department->localized('description'), 190) }}</p>
                            <a class="link-arrow" href="{{ localized_route('services', ['department' => $department->slug]) }}">{{ __('site.home.explore_services') }}
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section-sage">
        <div class="container">
            <div class="section-intro reveal">
                <span class="eyebrow">{{ __('site.home.services_eyebrow') }}</span>
                <div>
                    <h2>{{ __('site.home.services_title') }}</h2>
                    <p class="lead mt-2">{{ __('site.home.services_text') }}</p>
                </div>
            </div>
            @if($featuredServices->isNotEmpty())
                <div class="prestation-grid prestation-grid--3 reveal-stagger">
                    @foreach($featuredServices as $service)
                        <x-service-card :service="$service" :show-department="true" />
                    @endforeach
                </div>
            @else
                <div class="empty-state reveal">
                    <p>{{ __('site.common.no_results') }}</p>
                </div>
            @endif
            <div class="text-center mt-3">
                <a class="btn btn-primary" href="{{ localized_route('services') }}">{{ __('site.home.all_services') }}</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-intro reveal">
                <span class="eyebrow">{{ __('site.home.trainings_eyebrow') }}</span>
                <div>
                    <h2>{{ __('site.home.trainings_title') }}</h2>
                    <p class="lead mt-2">{{ __('site.home.trainings_text') }}</p>
                </div>
            </div>
            @if($trainings->isNotEmpty())
                <div class="training-grid reveal-stagger">
                    @foreach($trainings as $training)
                        <x-training-card :training="$training" />
                    @endforeach
                </div>
            @else
                <div class="empty-state reveal"><p>{{ __('site.common.no_results') }}</p></div>
            @endif
            <div class="text-center mt-3">
                <a class="btn btn-outline-dark" href="{{ localized_route('trainings') }}">{{ __('site.common.view_all') }}</a>
            </div>
        </div>
    </section>

    <section class="section section-cream">
        <div class="container">
            <div class="section-intro reveal">
                <span class="eyebrow">{{ __('site.home.projects_eyebrow') }}</span>
                <div>
                    <h2>{{ __('site.home.projects_title') }}</h2>
                    <p class="lead mt-2">{{ __('site.home.projects_text') }}</p>
                </div>
            </div>
            @if($projects->isNotEmpty())
                <div class="project-grid reveal-stagger">
                    @foreach($projects as $project)
                        <x-project-card :project="$project" :featured="$loop->first" />
                    @endforeach
                </div>
            @else
                <div class="empty-state reveal">
                    <h3>{{ __('site.projects.empty_title') }}</h3>
                    <p>{{ __('site.projects.empty_text') }}</p>
                </div>
            @endif
        </div>
    </section>

    <section class="section section-ivory">
        <div class="container why-grid">
            <div class="reveal">
                <span class="eyebrow">{{ __('site.home.why_eyebrow') }}</span>
                <h2>{{ __('site.home.why_title') }}</h2>
                <p class="lead mt-2">{{ __('site.home.why_intro') }}</p>
            </div>
            <div class="why-list reveal">
                @foreach(__('site.home.why') as $index => $value)
                    <div class="why-item">
                        <span class="num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3>{{ $value[0] }}</h3>
                            <p>{{ $value[1] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container reveal">
            <span class="eyebrow">{{ __('site.home.cta_eyebrow') }}</span>
            <h2>{{ __('site.home.cta_title') }}</h2>
            <p>{{ __('site.home.cta_text') }}</p>
            <div class="cta-actions">
                <a class="btn btn-gold" href="{{ localized_route('contact') }}">{{ __('site.home.cta_button') }}</a>
                <a class="btn btn-outline" href="{{ localized_route('services') }}">{{ __('site.home.discover_services') }}</a>
            </div>
        </div>
    </section>
@endsection
