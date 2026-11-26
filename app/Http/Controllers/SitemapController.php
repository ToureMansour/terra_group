<?php

namespace App\Http\Controllers;

use App\Models\Training;

class SitemapController extends Controller
{
    public function index()
    {
        $staticPaths = [
            'home' => '',
            'about' => 'about',
            'team' => 'team',
            'services' => 'services',
            'trainings' => 'trainings',
            'projects' => 'projects',
            'contact' => 'contact',
        ];

        $urls = [];

        foreach (['fr', 'en'] as $locale) {
            foreach ($staticPaths as $path) {
                $urls[] = [
                    'loc' => url('/'.$locale.($path !== '' ? '/'.$path : '')),
                    'lastmod' => now()->toDateString(),
                    'changefreq' => $path === '' ? 'weekly' : 'monthly',
                    'priority' => $path === '' ? '1.0' : '0.8',
                ];
            }
        }

        foreach (Training::published()->get() as $training) {
            foreach (['fr', 'en'] as $locale) {
                $urls[] = [
                    'loc' => route('trainings.show', ['locale' => $locale, 'training' => $training->id]),
                    'lastmod' => optional($training->updated_at)->toDateString() ?? now()->toDateString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ];
            }
        }

        return response()->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
