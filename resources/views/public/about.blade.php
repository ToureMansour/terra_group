@extends('layouts.public')

@section('meta_title', __('site.meta.about_title').' — '.setting('seo_title_suffix', 'TERRA Group'))
@section('meta_description', __('site.meta.about_description'))

@section('content')
    <section class="page-hero">
        <div class="container reveal">
            <div class="breadcrumb"><a href="{{ localized_route('home') }}">{{ __('site.nav.home') }}</a><span>/</span><span>{{ __('site.nav.about') }}</span></div>
            <span class="eyebrow">{{ __('site.about.eyebrow') }}</span>
            <h1>{{ __('site.about.title') }}</h1>
            <p class="lead">{{ __('site.about.lead') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div class="reveal reveal-left">
                <span class="eyebrow">{{ __('site.about.presentation_title') }}</span>
                <h2>{{ setting('about_presentation_title_'.app()->getLocale(), __('site.about.presentation_title')) }}</h2>
                <div class="prose mt-2">{!! text_to_html(setting('about_presentation_text_'.app()->getLocale())) !!}</div>
            </div>
            <div class="split-media reveal reveal-right">
                <div class="media-frame">
                    <img src="{{ image_url(setting('about_image'), '/images/photo-about.jpg') }}" alt="{{ setting('organization_name', 'TERRA Group') }}">
                    <span class="caption">{{ setting('tagline_'.app()->getLocale(), '') }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-sage">
        <div class="container grid-2">
            <div class="card reveal">
                <div class="card-body">
                    <span class="eyebrow">{{ setting('about_mission_title_'.app()->getLocale(), __('site.about.mission_title')) }}</span>
                    <h3 class="mt-1">{{ setting('about_mission_title_'.app()->getLocale(), __('site.about.mission_title')) }}</h3>
                    <div class="prose mt-1">{!! text_to_html(setting('about_mission_text_'.app()->getLocale())) !!}</div>
                </div>
            </div>
            <div class="card reveal">
                <div class="card-body">
                    <span class="eyebrow">{{ setting('about_vision_title_'.app()->getLocale(), __('site.about.vision_title')) }}</span>
                    <h3 class="mt-1">{{ setting('about_vision_title_'.app()->getLocale(), __('site.about.vision_title')) }}</h3>
                    <div class="prose mt-1">{!! text_to_html(setting('about_vision_text_'.app()->getLocale())) !!}</div>
                    <div class="prose mt-2">{!! text_to_html(setting('about_values_text_'.app()->getLocale())) !!}</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-intro reveal">
                <span class="eyebrow">{{ __('site.home.departments_eyebrow') }}</span>
                <div>
                    <h2>{{ __('site.about.departments_title') }}</h2>
                    <p class="lead mt-2">{{ __('site.about.departments_text') }}</p>
                </div>
            </div>

            <div class="expertise-grid reveal-stagger">
                @foreach($departments as $department)
                    @php($fallbacks = ['/images/photo-gis.jpg', '/images/photo-web.jpg', '/images/photo-design.jpg'])
                    <article class="expertise-card {{ $loop->first ? 'expertise-card--wide' : 'expertise-card--half' }} reveal">
                        <div class="expertise-media">
                            <img src="{{ image_url($department->image, $fallbacks[$loop->index % count($fallbacks)]) }}" alt="{{ $department->localized('name') }}" loading="lazy">
                        </div>
                        <div class="expertise-body">
                            <span class="expertise-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $department->localized('name') }}</h3>
                            @if($department->manager_title_fr || $department->manager_name)
                                <p class="muted"><strong>{{ $department->localized('manager_title') ?: __('site.about.manager') }} :</strong> {{ trim(($department->localized('manager_title') ?: '').' '.($department->manager_name ?? '')) }}</p>
                            @endif
                            @if($department->assistant_name)
                                <p class="muted"><strong>{{ __('site.about.assistant') }} :</strong> {{ $department->assistant_name }}</p>
                            @endif
                            @if($department->localized('support_team'))
                                <p class="muted"><strong>{{ __('site.about.support_team') }} :</strong> {{ $department->localized('support_team') }}</p>
                            @endif
                            <p>{{ excerpt_text($department->localized('description'), 200) }}</p>
                            <div class="tag-row">
                                @foreach($department->serviceCategories->take(5) as $category)
                                    <span class="tag">{{ $category->localized('name') }}</span>
                                @endforeach
                            </div>
                            <a class="link-arrow mt-2" href="{{ localized_route('services', ['department' => $department->slug]) }}">{{ __('site.home.explore_services') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if($teamPreview->isNotEmpty())
        <section class="section section-sage">
            <div class="container">
                <div class="section-intro reveal">
                    <span class="eyebrow">{{ __('site.team.eyebrow') }}</span>
                    <div>
                        <h2>{{ __('site.team.title') }}</h2>
                        <p class="lead mt-2">{{ __('site.team.preview_text') }}</p>
                    </div>
                </div>
                <div class="member-grid reveal-stagger">
                    @foreach($teamPreview as $member)
                        <x-member-card :member="$member" />
                    @endforeach
                </div>
                <div class="text-center mt-3">
                    <a class="btn btn-primary" href="{{ localized_route('team') }}">{{ __('site.team.view_all') }}</a>
                </div>
            </div>
        </section>
    @endif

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
