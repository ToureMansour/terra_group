<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="#1d4a30">
    <link rel="icon" href="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" type="image/jpeg">
    <link rel="apple-touch-icon" href="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}">
    <title>@yield('title', 'Administration').' — TERRA Group</title>
    <script>document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <x-preloader />
    @yield('content')
</body>
</html>
