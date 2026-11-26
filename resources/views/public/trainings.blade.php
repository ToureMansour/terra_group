@extends('layouts.public')

@section('meta_title', __('site.meta.trainings_title').' — '.setting('seo_title_suffix', 'TERRA Group'))
@section('meta_description', __('site.meta.trainings_description'))

@section('content')
    <section class="page-hero">
        <div class="container reveal">
            <div class="breadcrumb"><a href="{{ localized_route('home') }}">{{ __('site.nav.home') }}</a><span>/</span><span>{{ __('site.nav.trainings') }}</span></div>
            <span class="eyebrow">{{ __('site.trainings.eyebrow') }}</span>
            <h1>{{ __('site.trainings.title') }}</h1>
            <p class="lead">{{ __('site.trainings.lead') }}</p>
        </div>
    </section>

    <section class="section-tight section-cream">
        <div class="container">
            <div class="filter-bar">
                <a href="{{ localized_route('trainings') }}" class="{{ ! $selectedDepartment ? 'active' : '' }}">{{ __('site.common.all') }}</a>
                @foreach($departments as $department)
                    <a href="{{ localized_route('trainings', ['department' => $department->slug]) }}" class="{{ $selectedDepartment === $department->slug ? 'active' : '' }}">{{ $department->localized('name') }}</a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if($trainings->isNotEmpty())
                <div class="training-grid reveal-stagger">
                    @foreach($trainings as $training)
                        <x-training-card :training="$training" />
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <p>{{ __('site.trainings.empty') }}</p>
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
                <a class="btn btn-gold" href="{{ localized_route('contact') }}">{{ __('site.trainings.request_info') }}</a>
            </div>
        </div>
    </section>
@endsection
