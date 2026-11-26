<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('admin.dashboard.title')).' — TERRA Group</title>
    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="#1d4a30">
    <link rel="icon" href="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" type="image/jpeg">
    <link rel="apple-touch-icon" href="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}">
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <x-preloader />
    <div class="admin-layout">
        <aside class="admin-sidebar" data-admin-sidebar>
            <div class="admin-brand">
                <img src="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" alt="TERRA Group">
                <strong>TERRA Group</strong>
            </div>
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">{{ __('admin.nav.dashboard') }}</a>
                <a href="{{ route('admin.departments.index') }}" class="{{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">{{ __('admin.nav.departments') }}</a>
                <a href="{{ route('admin.members.index') }}" class="{{ request()->routeIs('admin.members.*') ? 'active' : '' }}">{{ __('admin.nav.members') }}</a>
                <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">{{ __('admin.nav.services') }}</a>
                <a href="{{ route('admin.trainings.index') }}" class="{{ request()->routeIs('admin.trainings.*') ? 'active' : '' }}">{{ __('admin.nav.trainings') }}</a>
                <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">{{ __('admin.nav.projects') }}</a>
                <a href="{{ route('admin.news.index') }}" class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}">{{ __('admin.nav.news') }}</a>
                <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">{{ __('admin.nav.messages') }}</a>
                <a href="{{ route('admin.media.index') }}" class="{{ request()->routeIs('admin.media.*') ? 'active' : '' }}">{{ __('admin.nav.media') }}</a>
                <a href="{{ route('admin.settings.edit') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">{{ __('admin.nav.settings') }}</a>
                <a href="/" target="_blank" rel="noopener">{{ __('admin.nav.view_site') }}</a>
            </nav>
        </aside>

        <div class="admin-main">
            <div class="admin-topbar">
                <div class="d-flex align-center gap-2">
                    <button class="btn btn-light admin-sidebar-toggle" type="button" data-admin-toggle aria-expanded="false">☰</button>
                    <h1>@yield('title', __('admin.dashboard.title'))</h1>
                </div>
                <div class="d-flex align-center gap-2">
                    <span class="muted">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="btn btn-outline-dark btn-sm" type="submit">{{ __('admin.auth.logout') }}</button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <ul>
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</body>
</html>
