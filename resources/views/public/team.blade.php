@extends('layouts.public')

@section('meta_title', __('site.team.title').' — '.setting('seo_title_suffix', 'TERRA Group'))
@section('meta_description', __('site.team.lead'))

@section('content')
    <section class="page-hero">
        <div class="container reveal">
            <div class="breadcrumb"><a href="{{ localized_route('home') }}">{{ __('site.nav.home') }}</a><span>/</span><span>{{ __('site.nav.about') }}</span><span>/</span><span>{{ __('site.team.title') }}</span></div>
            <span class="eyebrow">{{ __('site.team.eyebrow') }}</span>
            <h1>{{ __('site.team.title') }}</h1>
            <p class="lead">{{ __('site.team.lead') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if($members->isNotEmpty())
                <div class="member-grid reveal-stagger">
                    @foreach($members as $member)
                        <x-member-card :member="$member" />
                    @endforeach
                </div>
            @else
                <div class="empty-state reveal">
                    <h3>{{ __('site.team.empty_title') }}</h3>
                    <p>{{ __('site.team.empty_text') }}</p>
                </div>
            @endif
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
