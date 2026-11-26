@extends('layouts.public')

@section('meta_title', $training->localized('title').' — '.setting('seo_title_suffix', 'TERRA Group'))
@section('meta_description', excerpt_text($training->localized('description'), 155))

@section('content')
    <section class="page-hero">
        <div class="container reveal">
            <div class="breadcrumb"><a href="{{ localized_route('home') }}">{{ __('site.nav.home') }}</a><span>/</span><a href="{{ localized_route('trainings') }}">{{ __('site.nav.trainings') }}</a><span>/</span><span>{{ $training->localized('title') }}</span></div>
            <span class="eyebrow">{{ $training->department?->localized('name') ?? __('site.trainings.eyebrow') }}</span>
            <h1>{{ $training->localized('title') }}</h1>
            <p class="lead">{{ excerpt_text($training->localized('description'), 220) }}</p>
            <div class="tag-row">
                @if($training->category)<span class="tag gold">{{ $training->category->localized('name') }}</span>@endif
                @if($training->department)<span class="tag">{{ $training->department->localized('name') }}</span>@endif
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container article">
            <div class="detail-media reveal reveal-zoom">
                <img src="{{ image_url($training->image, '/images/photo-training.jpg') }}" alt="{{ $training->localized('title') }}">
            </div>

            <div class="prose mb-3">
                {!! text_to_html($training->localized('description')) !!}
            </div>

            <div class="grid-3 reveal-stagger">
                @if($training->localized('objectives'))
                    <div class="card reveal">
                        <div class="card-body">
                            <h3>{{ __('site.trainings.objectives') }}</h3>
                            <div class="prose">{!! text_to_html($training->localized('objectives')) !!}</div>
                        </div>
                    </div>
                @endif
                @if($training->localized('skills'))
                    <div class="card reveal">
                        <div class="card-body">
                            <h3>{{ __('site.trainings.skills') }}</h3>
                            <div class="prose">{!! text_to_html($training->localized('skills')) !!}</div>
                        </div>
                    </div>
                @endif
                @if($training->localized('modalities'))
                    <div class="card reveal">
                        <div class="card-body">
                            <h3>{{ __('site.trainings.modalities') }}</h3>
                            <div class="prose">{!! text_to_html($training->localized('modalities')) !!}</div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2 align-center mt-3">
                <a class="btn btn-primary" href="{{ localized_route('contact') }}">{{ __('site.trainings.request_info') }}</a>
                <a class="link-arrow" href="{{ localized_route('trainings') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
                    {{ __('site.common.back_to_trainings') }}
                </a>
            </div>
        </div>
    </section>
@endsection
