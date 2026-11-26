<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\MediaService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(private MediaService $media) {}

    private const IMAGE_KEYS = [
        'home_hero_image', 'home_presentation_image', 'about_image', 'logo_image',
    ];

    private const KEYS = [
        'organization_name', 'organization_legal_name', 'tagline_fr', 'tagline_en',
        'short_description_fr', 'short_description_en', 'footer_text_fr', 'footer_text_en',
        'contact_email', 'contact_phone', 'contact_address', 'contact_hours',
        'social_facebook', 'social_instagram', 'social_linkedin', 'social_youtube', 'social_x',
        'seo_title_suffix', 'seo_default_description_fr', 'seo_default_description_en',
        'seo_keywords_fr', 'seo_keywords_en', 'seo_og_image',
        'home_hero_title_fr', 'home_hero_title_en', 'home_hero_text_fr', 'home_hero_text_en', 'home_hero_image',
        'home_presentation_title_fr', 'home_presentation_title_en', 'home_presentation_text_fr', 'home_presentation_text_en', 'home_presentation_image',
        'about_presentation_title_fr', 'about_presentation_title_en', 'about_presentation_text_fr', 'about_presentation_text_en',
        'about_mission_title_fr', 'about_mission_title_en', 'about_mission_text_fr', 'about_mission_text_en',
        'about_vision_title_fr', 'about_vision_title_en', 'about_vision_text_fr', 'about_vision_text_en',
        'about_values_title_fr', 'about_values_title_en', 'about_values_text_fr', 'about_values_text_en',
        'about_collaboration_text_fr', 'about_collaboration_text_en', 'about_image', 'logo_image',
    ];

    public function edit()
    {
        return view('admin.settings.edit', [
            'settings' => Setting::many(self::KEYS),
        ]);
    }

    public function update(Request $request)
    {
        $rules = [];

        foreach (self::KEYS as $key) {
            if (in_array($key, self::IMAGE_KEYS, true)) {
                $rules[$key] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
            } elseif ($key === 'contact_email') {
                $rules[$key] = ['nullable', 'email', 'max:255'];
            } elseif (str_starts_with($key, 'social_')) {
                $rules[$key] = ['nullable', 'url', 'max:255'];
            } else {
                $rules[$key] = ['nullable', 'string', 'max:5000'];
            }
        }

        $data = $request->validate($rules);

        foreach (self::KEYS as $key) {
            if (in_array($key, self::IMAGE_KEYS, true)) {
                continue;
            }

            if (array_key_exists($key, $data)) {
                Setting::set($key, $data[$key]);
            }
        }

        foreach (self::IMAGE_KEYS as $imageKey) {
            if ($request->hasFile($imageKey)) {
                $previousPath = Setting::get($imageKey);
                $media = $this->media->store($request->file($imageKey), 'branding', $request->user()->id);
                Setting::set($imageKey, $media->path);
                $this->media->deletePathIfUnused($previousPath);
            }
        }

        return back()->with('success', __('admin.flash.settings_updated'));
    }
}
