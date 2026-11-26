<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'organization_name' => 'TERRA Group',
            'organization_legal_name' => 'TERRA Group',
            'tagline_fr' => 'Cartographie, solutions numériques, communication et formation',
            'tagline_en' => 'Mapping, digital solutions, communication and training',
            'short_description_fr' => 'TERRA Group propose des services professionnels en cartographie et SIG, télédétection, collecte et gestion de données, développement web, communication graphique et formation.',
            'short_description_en' => 'TERRA Group provides professional services in mapping and GIS, remote sensing, data collection and management, web development, graphic communication and training.',
            'footer_text_fr' => "Structure professionnelle orientée vers des solutions techniques adaptées, l'innovation, la qualité des services et la satisfaction des bénéficiaires.",
            'footer_text_en' => 'A professional organization focused on tailored technical solutions, innovation, service quality and beneficiary satisfaction.',
            'contact_email' => null,
            'contact_phone' => null,
            'contact_address' => null,
            'contact_hours' => null,
            'social_facebook' => null,
            'social_instagram' => null,
            'social_linkedin' => null,
            'social_youtube' => null,
            'social_x' => null,
            'seo_title_suffix' => 'TERRA Group',
            'seo_default_description_fr' => 'TERRA Group accompagne particuliers, entreprises, institutions, ONG et professionnels en cartographie, SIG, télédétection, développement web, communication et formation.',
            'seo_default_description_en' => 'TERRA Group supports individuals, businesses, institutions, NGOs and professionals in mapping, GIS, remote sensing, web development, communication and training.',
            'seo_keywords_fr' => 'TERRA Group, cartographie, SIG, télédétection, KoboToolbox, QGIS, développement web, communication graphique, formation',
            'seo_keywords_en' => 'TERRA Group, mapping, GIS, remote sensing, KoboToolbox, QGIS, web development, graphic communication, training',
            'seo_og_image' => '/images/photo-territory.jpg',
            'home_hero_title_fr' => 'Des solutions intelligentes pour comprendre, concevoir et transformer les territoires.',
            'home_hero_title_en' => 'Intelligent solutions to understand, design and transform territories.',
            'home_hero_text_fr' => "TERRA Group réunit trois pôles d'expertise — cartographie et SIG, développement web et solutions numériques, communication et création visuelle — pour transformer vos données, vos idées et votre image en solutions concrètes.",
            'home_hero_text_en' => 'TERRA Group brings together three areas of expertise — mapping and GIS, web development and digital solutions, communication and visual creation — to turn your data, ideas and image into practical solutions.',
            'home_hero_image' => '/images/photo-field.jpg',
            'home_presentation_title_fr' => 'Une expertise pluridisciplinaire au service des territoires',
            'home_presentation_title_en' => 'Multidisciplinary expertise at the service of territories',
            'home_presentation_text_fr' => "De la collecte de données de terrain à la diffusion d'une plateforme web, en passant par la production de cartes et de supports de communication, TERRA Group propose des prestations complémentaires et coordonne les compétences de ses départements.",
            'home_presentation_text_en' => 'From field data collection to the launch of a web platform, through map and communication material production, TERRA Group offers complementary services and coordinates the skills of its departments.',
            'home_presentation_image' => '/images/photo-about.jpg',
            'about_presentation_title_fr' => 'Présentation de TERRA Group',
            'about_presentation_title_en' => 'About TERRA Group',
            'about_presentation_text_fr' => "TERRA Group ambitionne de proposer des services professionnels dans plusieurs domaines complémentaires : cartographie et systèmes d'information géographique, télédétection et analyse de données satellitaires, collecte et gestion de données, développement web et solutions numériques, communication graphique et création visuelle, ainsi que formation et renforcement des capacités. La structure accompagne particuliers, entreprises, institutions, ONG, associations, étudiants et professionnels dans la réalisation de leurs projets.",
            'about_presentation_text_en' => 'TERRA Group aims to provide professional services across several complementary fields: mapping and geographic information systems, remote sensing and satellite data analysis, data collection and management, web development and digital solutions, graphic communication and visual creation, as well as training and capacity building. The organization supports individuals, businesses, institutions, NGOs, associations, students and professionals in delivering their projects.',
            'about_mission_title_fr' => 'Mission',
            'about_mission_title_en' => 'Mission',
            'about_mission_text_fr' => "Accompagner les clients dans la réalisation de leurs projets en mettant à disposition des solutions techniques adaptées à leurs besoins, avec un accent sur l'innovation, la qualité des services et la satisfaction des bénéficiaires.",
            'about_mission_text_en' => 'Support clients in delivering their projects by providing technical solutions tailored to their needs, with an emphasis on innovation, service quality and beneficiary satisfaction.',
            'about_vision_title_fr' => 'Vision et valeurs',
            'about_vision_title_en' => 'Vision and values',
            'about_vision_text_fr' => "Contenu provisoire : la vision et les valeurs officielles de TERRA Group seront précisées par la direction. En attendant, la structure s'engage à produire des prestations fiables, collaboratives et orientées vers l'utilité des bénéficiaires.",
            'about_vision_text_en' => 'Provisional content: TERRA Group\'s official vision and values will be specified by management. In the meantime, the organization is committed to delivering reliable, collaborative services focused on beneficiary usefulness.',
            'about_values_title_fr' => 'Principes directeurs',
            'about_values_title_en' => 'Guiding principles',
            'about_values_text_fr' => "Contenu provisoire : les valeurs officielles seront confirmées par la direction. TERRA Group privilégie d'ores et déjà la qualité, la collaboration entre départements, l'adaptation aux besoins et le renforcement des capacités.",
            'about_values_text_en' => 'Provisional content: official values will be confirmed by management. TERRA Group already prioritizes quality, collaboration between departments, needs-based adaptation and capacity building.',
            'about_collaboration_text_fr' => "Les départements de TERRA Group ne fonctionnent pas comme des structures isolées : ils collaborent pour proposer des solutions intégrées. Par exemple, une plateforme de cartographie interactive peut mobiliser le SIG et le développement web ; une étude d'évolution du couvert végétal peut combiner SIG et télédétection ; une collecte numérique peut s'appuyer sur KoboToolbox et la cartographie des résultats.",
            'about_collaboration_text_en' => "TERRA Group's departments do not operate as isolated structures: they collaborate to deliver integrated solutions. For example, an interactive mapping platform can combine GIS and web development; a vegetation cover study can combine GIS and remote sensing; digital data collection can rely on KoboToolbox and result mapping.",
            'about_image' => '/images/photo-about.jpg',
            'logo_image' => null,
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
