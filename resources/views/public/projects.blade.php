@extends('layouts.public')

@section('meta_title', __('site.meta.projects_title').' — '.setting('seo_title_suffix', 'TERRA Group'))
@section('meta_description', __('site.meta.projects_description'))

@section('content')
    <section class="page-hero">
        <div class="container reveal">
            <div class="breadcrumb"><a href="{{ localized_route('home') }}">{{ __('site.nav.home') }}</a><span>/</span><span>{{ __('site.nav.projects') }}</span></div>
            <span class="eyebrow">{{ __('site.projects.eyebrow') }}</span>
            <h1>{{ __('site.projects.title') }}</h1>
            <p class="lead">{{ __('site.projects.lead') }}</p>
        </div>
    </section>

    <section class="section-tight section-cream">
        <div class="container">
            <div class="filter-bar">
                <a href="{{ localized_route('projects') }}" class="{{ ! $selectedDepartment && ! $selectedCategory ? 'active' : '' }}">{{ __('site.common.all') }}</a>
                @foreach($departments as $department)
                    <a href="{{ localized_route('projects', ['department' => $department->slug]) }}" class="{{ $selectedDepartment === $department->slug ? 'active' : '' }}">{{ $department->localized('name') }}</a>
                @endforeach
            </div>
            @if($categories->isNotEmpty())
                <div class="filter-bar mt-1">
                    @foreach($categories as $category)
                        <a href="{{ localized_route('projects', array_filter(['department' => $selectedDepartment, 'category' => $category->slug])) }}" class="{{ $selectedCategory === $category->slug ? 'active' : '' }}">{{ $category->localized('name') }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section">
        <div class="container">
            @if($projects->isNotEmpty())
                <div class="project-grid reveal-stagger">
                    @foreach($projects as $project)
                        <x-project-card :project="$project" :featured="$loop->first" />
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <h3>{{ __('site.projects.empty_title') }}</h3>
                    <p>{{ __('site.projects.empty_text') }}</p>
                    <a class="btn btn-primary mt-2" href="{{ localized_route('contact') }}">{{ __('site.nav.request_info') }}</a>
                </div>
            @endif
        </div>
    </section>
@endsection
