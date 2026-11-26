@extends('layouts.public')

@section('meta_title', __('site.meta.contact_title').' — '.setting('seo_title_suffix', 'TERRA Group'))
@section('meta_description', __('site.meta.contact_description'))

@section('content')
    <section class="page-hero">
        <div class="container reveal">
            <div class="breadcrumb"><a href="{{ localized_route('home') }}">{{ __('site.nav.home') }}</a><span>/</span><span>{{ __('site.nav.contact') }}</span></div>
            <span class="eyebrow">{{ __('site.contact.eyebrow') }}</span>
            <h1>{{ __('site.contact.title') }}</h1>
            <p class="lead">{{ __('site.contact.lead') }}</p>
        </div>
    </section>

    <section class="section">
        <div class="container contact-grid">
            <div class="contact-card reveal reveal-left">
                <div class="card-body">
                    <span class="eyebrow">{{ __('site.contact.form_title') }}</span>
                    <h2>{{ __('site.contact.form_title') }}</h2>
                    @if(session('success'))
                        <div class="alert alert-success mt-2">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-error mt-2">
                            <ul>
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ localized_route('contact.store') }}" class="form-grid mt-2">
                        @csrf
                        <div class="field">
                            <label for="name">{{ __('site.contact.name') }} <span aria-hidden="true">*</span></label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name">
                            @error('name')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="email">{{ __('site.contact.email') }} <span aria-hidden="true">*</span></label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
                            @error('email')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="phone">{{ __('site.contact.phone') }} <span class="muted">({{ __('site.common.optional') }})</span></label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel">
                            @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="department_id">{{ __('site.contact.department') }}</label>
                            <select id="department_id" name="department_id">
                                <option value="">{{ __('site.contact.no_department') }}</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->localized('name') }}</option>
                                @endforeach
                            </select>
                            @error('department_id')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="subject">{{ __('site.contact.subject') }} <span aria-hidden="true">*</span></label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required>
                            @error('subject')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="message">{{ __('site.contact.message') }} <span aria-hidden="true">*</span></label>
                            <textarea id="message" name="message" required>{{ old('message') }}</textarea>
                            @error('message')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field full">
                            <label class="check-field">
                                <input type="checkbox" name="privacy_consent" value="1" @checked(old('privacy_consent')) required>
                                <span>{{ __('site.contact.consent') }}</span>
                            </label>
                            @error('privacy_consent')<span class="field-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field full">
                            <button class="btn btn-primary" type="submit">{{ __('site.contact.submit') }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <aside class="reveal reveal-right">
                <div class="contact-card">
                    <div class="card-media">
                        <img src="{{ image_url(null, '/images/photo-contact.jpg') }}" alt="{{ setting('organization_name', 'TERRA Group') }}" loading="lazy">
                    </div>
                    <div class="card-body">
                        <h2>{{ __('site.contact.info_title') }}</h2>
                        <div class="contact-info mt-2">
                            @if(setting('contact_address'))
                                <div class="contact-info-item">
                                    <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s-7-5.3-7-11a7 7 0 1 1 14 0c0 5.7-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                                    <div><strong>{{ __('site.contact.address') }}</strong><p>{{ setting('contact_address') }}</p></div>
                                </div>
                            @endif
                            @if(setting('contact_email'))
                                <div class="contact-info-item">
                                    <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
                                    <div><strong>{{ __('site.contact.email_label') }}</strong><p><a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></p></div>
                                </div>
                            @endif
                            @if(setting('contact_phone'))
                                <div class="contact-info-item">
                                    <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.6a2 2 0 0 1-.5 2.1L8 9.6a16 16 0 0 0 6 6l1.2-1.3a2 2 0 0 1 2.1-.4c.8.3 1.7.5 2.6.7a2 2 0 0 1 1.7 2Z"/></svg></span>
                                    <div><strong>{{ __('site.contact.phone_label') }}</strong><p><a href="tel:{{ setting('contact_phone') }}">{{ setting('contact_phone') }}</a></p></div>
                                </div>
                            @endif
                            @if(setting('contact_hours'))
                                <div class="contact-info-item">
                                    <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                                    <div><strong>{{ __('site.contact.hours') }}</strong><p>{{ setting('contact_hours') }}</p></div>
                                </div>
                            @endif
                            @if(!setting('contact_address') && !setting('contact_email') && !setting('contact_phone') && !setting('contact_hours'))
                                <p>{{ __('site.contact.not_configured') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
