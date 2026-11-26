<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('meta_title', setting('organization_name', 'TERRA Group').' — '.setting('seo_title_suffix', 'TERRA Group'))</title>
    <meta name="description" content="@yield('meta_description', setting('seo_default_description_'.app()->getLocale(), ''))">
    <meta name="keywords" content="@yield('meta_keywords', setting('seo_keywords_'.app()->getLocale(), ''))">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="fr" href="{{ localized_url('fr') }}">
    <link rel="alternate" hreflang="en" href="{{ localized_url('en') }}">
    <link rel="alternate" hreflang="x-default" href="{{ localized_url('fr') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('meta_title', setting('organization_name', 'TERRA Group'))">
    <meta property="og:description" content="@yield('meta_description', setting('seo_default_description_'.app()->getLocale(), ''))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('meta_image', image_url(setting('seo_og_image'), '/images/photo-territory.jpg'))">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="@yield('meta_image', image_url(setting('seo_og_image'), '/images/photo-territory.jpg'))">
    <meta name="theme-color" content="#1d4a30">
    <link rel="icon" href="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" type="image/jpeg">
    <link rel="apple-touch-icon" href="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}">
    <script>
        document.documentElement.classList.add('js');
        try {
            if (!sessionStorage.getItem('terra-visited')) {
                document.documentElement.classList.add('first-visit');
                sessionStorage.setItem('terra-visited', '1');
            }
        } catch (error) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-preloader />
    <a class="skip-link" href="#main-content">{{ __('site.common.skip_to_content') }}</a>
    @include('public.partials.header')

    <main id="main-content">
        @yield('content')
    </main>

    @include('public.partials.footer')

    <button type="button" class="back-to-top" data-back-to-top aria-label="{{ __('site.common.back_to_top') }}" title="{{ __('site.common.back_to_top') }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
    </button>
</body>
</html>
