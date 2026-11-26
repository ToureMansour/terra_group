@extends('layouts.admin')

@section('title', __('admin.nav.settings'))

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="admin-panel mb-3">
            <div class="admin-panel-head"><h3>Identité et organisation</h3></div>
            <div class="admin-panel-body form-grid">
                @include('admin.settings._field', ['name' => 'organization_name', 'label' => 'Nom de l’organisation', 'value' => $settings['organization_name'] ?? null])
                @include('admin.settings._field', ['name' => 'organization_legal_name', 'label' => 'Raison sociale / nom officiel', 'value' => $settings['organization_legal_name'] ?? null])
                @foreach(['fr' => 'Français', 'en' => 'English'] as $locale => $language)
                    @include('admin.settings._field', ['name' => "tagline_{$locale}", 'label' => "Slogan ($language)", 'value' => $settings["tagline_{$locale}"] ?? null])
                    @include('admin.settings._field', ['name' => "short_description_{$locale}", 'label' => "Description courte ($language)", 'value' => $settings["short_description_{$locale}"] ?? null, 'type' => 'textarea', 'rows' => 3])
                    @include('admin.settings._field', ['name' => "footer_text_{$locale}", 'label' => "Texte du pied de page ($language)", 'value' => $settings["footer_text_{$locale}"] ?? null, 'type' => 'textarea', 'rows' => 3])
                @endforeach
                @include('admin.settings._image', ['name' => 'logo_image', 'label' => 'Logo', 'value' => $settings['logo_image'] ?? null])
            </div>
        </div>

        <div class="admin-panel mb-3">
            <div class="admin-panel-head"><h3>Coordonnées et réseaux sociaux</h3></div>
            <div class="admin-panel-body form-grid">
                @include('admin.settings._field', ['name' => 'contact_email', 'label' => 'E-mail', 'value' => $settings['contact_email'] ?? null, 'type' => 'email'])
                @include('admin.settings._field', ['name' => 'contact_phone', 'label' => 'Téléphone', 'value' => $settings['contact_phone'] ?? null])
                @include('admin.settings._field', ['name' => 'contact_hours', 'label' => 'Horaires', 'value' => $settings['contact_hours'] ?? null])
                @include('admin.settings._field', ['name' => 'contact_address', 'label' => 'Adresse physique', 'value' => $settings['contact_address'] ?? null, 'type' => 'textarea', 'rows' => 2, 'full' => true])
                @foreach(['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'x' => 'X'] as $network => $label)
                    @include('admin.settings._field', ['name' => "social_{$network}", 'label' => $label, 'value' => $settings["social_{$network}"] ?? null, 'type' => 'url'])
                @endforeach
            </div>
        </div>

        <div class="admin-panel mb-3">
            <div class="admin-panel-head"><h3>SEO</h3></div>
            <div class="admin-panel-body form-grid">
                @include('admin.settings._field', ['name' => 'seo_title_suffix', 'label' => 'Suffixe des titres', 'value' => $settings['seo_title_suffix'] ?? null])
                @include('admin.settings._field', ['name' => 'seo_og_image', 'label' => 'Image Open Graph (chemin)', 'value' => $settings['seo_og_image'] ?? null])
                @foreach(['fr' => 'Français', 'en' => 'English'] as $locale => $language)
                    @include('admin.settings._field', ['name' => "seo_default_description_{$locale}", 'label' => "Description SEO par défaut ($language)", 'value' => $settings["seo_default_description_{$locale}"] ?? null, 'type' => 'textarea', 'rows' => 3])
                    @include('admin.settings._field', ['name' => "seo_keywords_{$locale}", 'label' => "Mots-clés SEO ($language)", 'value' => $settings["seo_keywords_{$locale}"] ?? null])
                @endforeach
            </div>
        </div>

        <div class="admin-panel mb-3">
            <div class="admin-panel-head"><h3>Accueil</h3></div>
            <div class="admin-panel-body form-grid">
                @foreach(['fr' => 'Français', 'en' => 'English'] as $locale => $language)
                    @include('admin.settings._field', ['name' => "home_hero_title_{$locale}", 'label' => "Titre du hero ($language)", 'value' => $settings["home_hero_title_{$locale}"] ?? null])
                    @include('admin.settings._field', ['name' => "home_hero_text_{$locale}", 'label' => "Texte du hero ($language)", 'value' => $settings["home_hero_text_{$locale}"] ?? null, 'type' => 'textarea', 'rows' => 3])
                    @include('admin.settings._field', ['name' => "home_presentation_title_{$locale}", 'label' => "Titre présentation ($language)", 'value' => $settings["home_presentation_title_{$locale}"] ?? null])
                    @include('admin.settings._field', ['name' => "home_presentation_text_{$locale}", 'label' => "Texte présentation ($language)", 'value' => $settings["home_presentation_text_{$locale}"] ?? null, 'type' => 'textarea', 'rows' => 4])
                @endforeach
                @include('admin.settings._image', ['name' => 'home_hero_image', 'label' => 'Image hero', 'value' => $settings['home_hero_image'] ?? null])
                @include('admin.settings._image', ['name' => 'home_presentation_image', 'label' => 'Image présentation', 'value' => $settings['home_presentation_image'] ?? null])
            </div>
        </div>

        <div class="admin-panel mb-3">
            <div class="admin-panel-head"><h3>À propos</h3></div>
            <div class="admin-panel-body form-grid">
                @foreach(['fr' => 'Français', 'en' => 'English'] as $locale => $language)
                    @foreach([
                        'about_presentation_title' => 'Titre présentation',
                        'about_presentation_text' => 'Texte présentation',
                        'about_mission_title' => 'Titre mission',
                        'about_mission_text' => 'Texte mission',
                        'about_vision_title' => 'Titre vision et valeurs',
                        'about_vision_text' => 'Texte vision et valeurs',
                        'about_values_title' => 'Titre principes directeurs',
                        'about_values_text' => 'Texte principes directeurs',
                        'about_collaboration_text' => 'Texte collaboration',
                    ] as $base => $label)
                        @include('admin.settings._field', [
                            'name' => "{$base}_{$locale}",
                            'label' => "{$label} ($language)",
                            'value' => $settings["{$base}_{$locale}"] ?? null,
                            'type' => str_contains($base, '_text') || str_ends_with($base, '_text') ? 'textarea' : 'text',
                            'rows' => 4,
                        ])
                    @endforeach
                @endforeach
                @include('admin.settings._image', ['name' => 'about_image', 'label' => 'Image à propos', 'value' => $settings['about_image'] ?? null])
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button>
        </div>
    </form>
@endsection
