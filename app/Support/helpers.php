<?php

use App\Models\Setting;
use Illuminate\Support\Str;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('image_url')) {
    function image_url(?string $path, string $fallback = '/images/placeholder.svg'): string
    {
        if (blank($path)) {
            return asset($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        return asset('uploads/'.$path);
    }
}

if (! function_exists('localized_route')) {
    function localized_route(string $name, array $parameters = []): string
    {
        return route($name, array_merge(['locale' => app()->getLocale()], $parameters));
    }
}

if (! function_exists('localized_url')) {
    function localized_url(string $locale): string
    {
        $path = request()->path();
        $segments = explode('/', $path);

        if (in_array($segments[0] ?? '', ['fr', 'en'], true)) {
            array_shift($segments);
        }

        $path = implode('/', $segments);

        return '/'.$locale.($path !== '' ? '/'.$path : '');
    }
}

if (! function_exists('text_to_html')) {
    function text_to_html(?string $text): string
    {
        return nl2br(e($text ?? ''));
    }
}

if (! function_exists('excerpt_text')) {
    function excerpt_text(?string $text, int $length = 180): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($text ?? ''))), $length);
    }
}
