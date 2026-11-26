@php($departments = \App\Models\Department::active()->get(['id', 'slug', 'name_fr', 'name_en']))
@php($socials = array_filter(['facebook' => setting('social_facebook'), 'instagram' => setting('social_instagram'), 'linkedin' => setting('social_linkedin'), 'youtube' => setting('social_youtube'), 'x' => setting('social_x')]))

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" alt="{{ setting('organization_name', 'TERRA Group') }}">
                <strong>{{ setting('organization_name', 'TERRA Group') }}</strong>
                <p>{{ setting('footer_text_'.app()->getLocale(), setting('short_description_'.app()->getLocale(), '')) }}</p>
            </div>

            <div>
                <h4>{{ __('site.footer.navigation') }}</h4>
                <ul>
                    <li><a href="{{ localized_route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li><a href="{{ localized_route('about') }}">{{ __('site.nav.about') }}</a></li>
                    <li><a href="{{ localized_route('team') }}">{{ __('site.nav.team') }}</a></li>
                    <li><a href="{{ localized_route('services') }}">{{ __('site.nav.services') }}</a></li>
                    <li><a href="{{ localized_route('trainings') }}">{{ __('site.nav.trainings') }}</a></li>
                    <li><a href="{{ localized_route('projects') }}">{{ __('site.nav.projects') }}</a></li>
                </ul>
            </div>

            <div>
                <h4>{{ __('site.footer.expertise') }}</h4>
                <ul>
                    @foreach($departments as $department)
                        <li><a href="{{ localized_route('services', ['department' => $department->slug]) }}">{{ $department->localized('name') }}</a></li>
                    @endforeach
                    <li><a href="{{ localized_route('trainings') }}">{{ __('site.nav.trainings') }}</a></li>
                </ul>
            </div>

            <div class="footer-contact">
                <h4>{{ __('site.footer.contact') }}</h4>
                @if(setting('contact_address'))<p>{{ setting('contact_address') }}</p>@endif
                @if(setting('contact_email'))<p><a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></p>@endif
                @if(setting('contact_phone'))<p><a href="tel:{{ setting('contact_phone') }}">{{ setting('contact_phone') }}</a></p>@endif
                @if(setting('contact_hours'))<p>{{ setting('contact_hours') }}</p>@endif
                @if(!setting('contact_address') && !setting('contact_email') && !setting('contact_phone'))
                    <p>{{ __('site.contact.not_configured') }}</p>
                @endif

                @if(count($socials))
                    <div class="footer-social">
                        @foreach($socials as $network => $url)
                            <a href="{{ $url }}" rel="noopener noreferrer" target="_blank">{{ ucfirst($network) }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ setting('organization_name', 'TERRA Group') }} — {{ __('site.footer.rights') }}</span>
            <nav class="lang-switch" aria-label="{{ __('site.footer.language') }}">
                <a href="{{ localized_url('fr') }}" class="{{ app()->getLocale() === 'fr' ? 'active' : '' }}">FR</a>
                <a href="{{ localized_url('en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
            </nav>
        </div>
    </div>
</footer>
