<header class="site-header" data-site-header>
    <div class="container header-inner">
        <a class="brand" href="{{ localized_route('home') }}" aria-label="{{ setting('organization_name', 'TERRA Group') }}">
            <span class="brand-logo">
                <img src="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" alt="{{ setting('organization_name', 'TERRA Group') }}">
            </span>
        </a>

        <nav class="main-nav" aria-label="{{ __('site.nav.home') }}">
            <a href="{{ localized_route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">{{ __('site.nav.home') }}</a>
            <a href="{{ localized_route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">{{ __('site.nav.about') }}</a>
            <a href="{{ localized_route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">{{ __('site.nav.services') }}</a>
            <a href="{{ localized_route('trainings') }}" class="{{ request()->routeIs('trainings') ? 'active' : '' }}">{{ __('site.nav.trainings') }}</a>
            <a href="{{ localized_route('projects') }}" class="{{ request()->routeIs('projects') ? 'active' : '' }}">{{ __('site.nav.projects') }}</a>
        </nav>

        <div class="header-actions">
            <nav class="lang-switch" aria-label="{{ __('site.footer.language') }}">
                <a href="{{ localized_url('fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}" hreflang="fr">FR</a>
                <a href="{{ localized_url('en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}" hreflang="en">EN</a>
            </nav>
            <a class="btn btn-primary btn-sm" href="{{ localized_route('contact') }}">{{ __('site.nav.request_info') }}</a>
            <button class="nav-toggle" type="button" data-nav-toggle aria-label="{{ __('site.nav.menu') }}" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <div class="mobile-panel" data-mobile-panel>
        <div class="container">
            <nav aria-label="Mobile">
                <a href="{{ localized_route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">{{ __('site.nav.home') }}</a>
                <a href="{{ localized_route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">{{ __('site.nav.about') }}</a>
                <a href="{{ localized_route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">{{ __('site.nav.services') }}</a>
                <a href="{{ localized_route('trainings') }}" class="{{ request()->routeIs('trainings') ? 'active' : '' }}">{{ __('site.nav.trainings') }}</a>
                <a href="{{ localized_route('projects') }}" class="{{ request()->routeIs('projects') ? 'active' : '' }}">{{ __('site.nav.projects') }}</a>
            </nav>
            <div class="header-actions">
                <nav class="lang-switch" aria-label="{{ __('site.footer.language') }}">
                    <a href="{{ localized_url('fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">FR</a>
                    <a href="{{ localized_url('en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                </nav>
                <a class="btn btn-primary" href="{{ localized_route('contact') }}">{{ __('site.nav.request_info') }}</a>
            </div>
        </div>
    </div>
</header>
