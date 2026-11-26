<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCatalogSeeder extends Seeder
{
    /**
     * Seed a short catalog: a few grouped services per department, each with a brief description.
     * Categories and services that are no longer part of the catalog are removed.
     */
    public function run(): void
    {
        foreach ($this->catalog() as $departmentSlug => $categories) {
            $department = Department::where('slug', $departmentSlug)->firstOrFail();
            $keptCategoryIds = [];

            foreach ($categories as $index => $categoryData) {
                $category = ServiceCategory::updateOrCreate(
                    ['department_id' => $department->id, 'name_fr' => $categoryData['name_fr']],
                    [
                        'name_en' => $categoryData['name_en'],
                        'description_fr' => null,
                        'description_en' => null,
                        'image' => $categoryData['image'],
                        'sort_order' => ($index + 1) * 10,
                        'is_active' => true,
                    ]
                );

                $keptCategoryIds[] = $category->id;
                $keptServiceIds = [];

                foreach ($categoryData['services'] as $serviceIndex => $serviceData) {
                    $keptServiceIds[] = Service::updateOrCreate(
                        ['service_category_id' => $category->id, 'title_fr' => $serviceData['title_fr']],
                        [
                            'title_en' => $serviceData['title_en'],
                            'description_fr' => $serviceData['description_fr'],
                            'description_en' => $serviceData['description_en'],
                            'sort_order' => ($serviceIndex + 1) * 10,
                            'is_published' => true,
                        ]
                    )->id;
                }

                $category->services()->whereKeyNot($keptServiceIds)->delete();
            }

            ServiceCategory::query()
                ->where('department_id', $department->id)
                ->whereKeyNot($keptCategoryIds)
                ->delete();
        }
    }

    /**
     * @return array<string, list<array{name_fr: string, name_en: string, image: string, services: list<array{title_fr: string, title_en: string, description_fr: string, description_en: string}>}>>
     */
    private function catalog(): array
    {
        return [
            'cartographie-sig-teledetection' => [
                [
                    'name_fr' => 'Cartographie et SIG',
                    'name_en' => 'Mapping and GIS',
                    'image' => '/images/photo-territory.jpg',
                    'services' => [
                        [
                            'title_fr' => 'Cartographie thématique',
                            'title_en' => 'Thematic mapping',
                            'description_fr' => 'Cartes de localisation, d’occupation des sols, de ressources naturelles, d’infrastructures ou de zones à risques, prêtes pour vos rapports, études et mémoires.',
                            'description_en' => 'Location, land use, natural resource, infrastructure or risk area maps, ready for your reports, studies and theses.',
                        ],
                        [
                            'title_fr' => 'Analyse spatiale et bases de données SIG',
                            'title_en' => 'Spatial analysis and GIS databases',
                            'description_fr' => 'Géotraitement, géoréférencement, numérisation et structuration de vos données dans des bases géographiques fiables.',
                            'description_en' => 'Geoprocessing, georeferencing, digitization and structuring of your data into reliable geographic databases.',
                        ],
                    ],
                ],
                [
                    'name_fr' => 'Données et télédétection',
                    'name_en' => 'Data and remote sensing',
                    'image' => '/images/photo-field.jpg',
                    'services' => [
                        [
                            'title_fr' => 'Collecte de données terrain',
                            'title_en' => 'Field data collection',
                            'description_fr' => 'Formulaires KoboToolbox, enquêtes mobiles géolocalisées, suivi de la collecte et nettoyage des données.',
                            'description_en' => 'KoboToolbox forms, geolocated mobile surveys, collection monitoring and data cleaning.',
                        ],
                        [
                            'title_fr' => 'Télédétection et imagerie satellitaire',
                            'title_en' => 'Remote sensing and satellite imagery',
                            'description_fr' => 'Traitement d’images satellites et de drones pour suivre l’évolution des territoires, de la végétation et de l’occupation des sols.',
                            'description_en' => 'Satellite and drone image processing to monitor changes in territories, vegetation and land use.',
                        ],
                    ],
                ],
                [
                    'name_fr' => 'Formation et accompagnement',
                    'name_en' => 'Training and support',
                    'image' => '/images/photo-training.jpg',
                    'services' => [
                        [
                            'title_fr' => 'Formations SIG et télédétection',
                            'title_en' => 'GIS and remote sensing training',
                            'description_fr' => 'Formations pratiques sur QGIS, KoboToolbox et l’imagerie satellitaire, de l’initiation au perfectionnement.',
                            'description_en' => 'Hands-on training on QGIS, KoboToolbox and satellite imagery, from beginner to advanced level.',
                        ],
                        [
                            'title_fr' => 'Appui aux études et mémoires',
                            'title_en' => 'Support for studies and theses',
                            'description_fr' => 'Accompagnement méthodologique et cartographique des étudiants, chercheurs et bureaux d’études.',
                            'description_en' => 'Methodological and mapping support for students, researchers and consulting firms.',
                        ],
                    ],
                ],
            ],
            'developpement-web' => [
                [
                    'name_fr' => 'Création web',
                    'name_en' => 'Web creation',
                    'image' => '/images/photo-web.jpg',
                    'services' => [
                        [
                            'title_fr' => 'Site vitrine',
                            'title_en' => 'Showcase website',
                            'description_fr' => 'Un site professionnel et adapté aux mobiles pour présenter votre activité, vos services et vos coordonnées.',
                            'description_en' => 'A professional, mobile-friendly website to present your business, services and contact details.',
                        ],
                        [
                            'title_fr' => 'Site e-commerce',
                            'title_en' => 'E-commerce website',
                            'description_fr' => 'Une boutique en ligne avec catalogue, panier, paiement sécurisé et gestion des commandes.',
                            'description_en' => 'An online store with catalog, cart, secure payment and order management.',
                        ],
                        [
                            'title_fr' => 'Applications web et mobiles',
                            'title_en' => 'Web and mobile applications',
                            'description_fr' => 'Plateformes sur mesure, outils de gestion, tableaux de bord et applications mobiles pour digitaliser vos activités.',
                            'description_en' => 'Custom platforms, management tools, dashboards and mobile apps to digitize your activities.',
                        ],
                    ],
                ],
                [
                    'name_fr' => 'Suivi et performance',
                    'name_en' => 'Support and performance',
                    'image' => '/images/photo-contact.jpg',
                    'services' => [
                        [
                            'title_fr' => 'Maintenance et hébergement',
                            'title_en' => 'Maintenance and hosting',
                            'description_fr' => 'Mises à jour, sauvegardes, nom de domaine, hébergement, certificat SSL et assistance technique.',
                            'description_en' => 'Updates, backups, domain name, hosting, SSL certificate and technical support.',
                        ],
                        [
                            'title_fr' => 'Référencement et sécurité',
                            'title_en' => 'SEO and security',
                            'description_fr' => 'Meilleure visibilité sur Google, optimisation des performances et protection de votre site contre les attaques.',
                            'description_en' => 'Better visibility on Google, performance optimization and protection of your website against attacks.',
                        ],
                        [
                            'title_fr' => 'Formation en développement web',
                            'title_en' => 'Web development training',
                            'description_fr' => 'Initiation et perfectionnement à la création, à la gestion et à l’administration de sites web.',
                            'description_en' => 'Beginner and advanced training in building, managing and administering websites.',
                        ],
                    ],
                ],
            ],
            'communication-graphisme' => [
                [
                    'name_fr' => 'Création visuelle',
                    'name_en' => 'Visual creation',
                    'image' => '/images/photo-design.jpg',
                    'services' => [
                        [
                            'title_fr' => 'Identité visuelle et logo',
                            'title_en' => 'Visual identity and logo',
                            'description_fr' => 'Logo, charte graphique et éléments de marque pour une image cohérente et facile à reconnaître.',
                            'description_en' => 'Logo, brand guidelines and brand assets for a consistent, recognizable image.',
                        ],
                        [
                            'title_fr' => 'Supports graphiques',
                            'title_en' => 'Graphic materials',
                            'description_fr' => 'Affiches, flyers, brochures, cartes de visite, rapports et présentations au rendu professionnel.',
                            'description_en' => 'Posters, flyers, brochures, business cards, reports and presentations with a professional finish.',
                        ],
                        [
                            'title_fr' => 'Impression des supports',
                            'title_en' => 'Printing',
                            'description_fr' => 'Suivi de fabrication et impression de vos supports et objets publicitaires.',
                            'description_en' => 'Production follow-up and printing of your materials and promotional items.',
                        ],
                    ],
                ],
                [
                    'name_fr' => 'Communication',
                    'name_en' => 'Communication',
                    'image' => '/images/photo-contact.jpg',
                    'services' => [
                        [
                            'title_fr' => 'Communication digitale',
                            'title_en' => 'Digital communication',
                            'description_fr' => 'Gestion des réseaux sociaux, visuels de publication, campagnes et stratégie de contenu.',
                            'description_en' => 'Social media management, post visuals, campaigns and content strategy.',
                        ],
                        [
                            'title_fr' => 'Communication institutionnelle et événementielle',
                            'title_en' => 'Corporate and event communication',
                            'description_fr' => 'Plans de communication, supports d’événements, kakémonos et signalétique.',
                            'description_en' => 'Communication plans, event materials, roll-up banners and signage.',
                        ],
                        [
                            'title_fr' => 'Photo, vidéo et multimédia',
                            'title_en' => 'Photo, video and multimedia',
                            'description_fr' => 'Reportages photo, vidéos promotionnelles, montage et animations pour vos contenus.',
                            'description_en' => 'Photo reports, promotional videos, editing and animations for your content.',
                        ],
                    ],
                ],
            ],
        ];
    }
}
