<?php

namespace App\Models\Concerns;

trait HasBilingualContent
{
    public function localized(string $field): ?string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'fr';
        $fallback = $locale === 'en' ? 'fr' : 'en';

        $value = $this->{"{$field}_{$locale}"} ?? null;

        if (filled($value)) {
            return $value;
        }

        return $this->{"{$field}_{$fallback}"} ?? null;
    }
}
