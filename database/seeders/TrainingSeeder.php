<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Training;
use App\Models\TrainingCategory;
use Illuminate\Database\Seeder;

class TrainingSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_fr' => 'Cartographie, SIG et télédétection', 'name_en' => 'Mapping, GIS and remote sensing', 'slug' => 'cartographie-sig-teledetection'],
            ['name_fr' => 'Collecte et gestion des données', 'name_en' => 'Data collection and management', 'slug' => 'collecte-gestion-donnees'],
            ['name_fr' => 'Analyse spatiale', 'name_en' => 'Spatial analysis', 'slug' => 'analyse-spatiale'],
            ['name_fr' => 'Développement web', 'name_en' => 'Web development', 'slug' => 'developpement-web'],
            ['name_fr' => 'Conception de sites web', 'name_en' => 'Website design', 'slug' => 'conception-sites-web'],
        ];

        foreach ($categories as $index => $category) {
            TrainingCategory::updateOrCreate(['slug' => $category['slug']], $category + ['sort_order' => ($index + 1) * 10, 'is_active' => true]);
        }

        $geo = Department::where('slug', 'cartographie-sig-teledetection')->firstOrFail();
        $web = Department::where('slug', 'developpement-web')->firstOrFail();

        $modalitiesGeoFr = 'Présentiel ou à distance, individuel ou en groupe, selon les besoins des bénéficiaires.';
        $modalitiesGeoEn = 'In-person or remote, individual or group-based, according to beneficiaries’ needs.';
        $modalitiesWebFr = 'Formation axée sur la pratique, les exercices, les travaux dirigés et les projets réels ou simulés. Modalités présentiel ou à distance, individuel ou en groupe, selon les besoins.';
        $modalitiesWebEn = 'Training focused on practice, exercises, guided work and real or simulated projects. In-person or remote delivery, individual or group-based, according to needs.';

        $trainings = [
            [
                'department_id' => $geo->id,
                'training_category_id' => TrainingCategory::where('slug', 'cartographie-sig-teledetection')->value('id'),
                'title_fr' => 'Formation pratique QGIS et systèmes d’information géographique',
                'title_en' => 'Practical QGIS and GIS training',
                'description_fr' => 'Maîtrise des concepts SIG, import de données, géoréférencement, mise en page et production de cartes.',
                'description_en' => 'Mastery of GIS concepts, data import, georeferencing, layout and map production.',
                'objectives_fr' => 'Comprendre les principes des SIG, manipuler QGIS, préparer des données spatiales et produire des cartes exploitables.',
                'objectives_en' => 'Understand GIS principles, use QGIS, prepare spatial data and produce usable maps.',
                'skills_fr' => 'Import et traitement de couches, géoréférencement, styles cartographiques, mises en page et export de cartes.',
                'skills_en' => 'Layer import and processing, georeferencing, cartographic styling, layouts and map export.',
                'modalities_fr' => $modalitiesGeoFr,
                'modalities_en' => $modalitiesGeoEn,
                'image' => '/images/photo-training.jpg',
                'sort_order' => 10,
            ],
            [
                'department_id' => $geo->id,
                'training_category_id' => TrainingCategory::where('slug', 'cartographie-sig-teledetection')->value('id'),
                'title_fr' => 'Cartographie numérique et production de cartes',
                'title_en' => 'Digital cartography and map production',
                'description_fr' => 'Initiation et perfectionnement en cartographie numérique pour cartes thématiques, administratives et scientifiques.',
                'description_en' => 'Introduction and advanced digital cartography for thematic, administrative and scientific maps.',
                'objectives_fr' => 'Concevoir des cartes lisibles, hiérarchisées et adaptées aux rapports, mémoires et projets.',
                'objectives_en' => 'Design readable, well-structured maps adapted to reports, theses and projects.',
                'skills_fr' => 'Choix des échelles, symbolisation, légendes, mises en page et contrôle qualité.',
                'skills_en' => 'Scale selection, symbology, legends, layouts and quality control.',
                'modalities_fr' => $modalitiesGeoFr,
                'modalities_en' => $modalitiesGeoEn,
                'image' => '/images/photo-training.jpg',
                'sort_order' => 20,
            ],
            [
                'department_id' => $geo->id,
                'training_category_id' => TrainingCategory::where('slug', 'collecte-gestion-donnees')->value('id'),
                'title_fr' => 'KoboToolbox et KoboCollect : collecte de données sur le terrain',
                'title_en' => 'KoboToolbox and KoboCollect: field data collection',
                'description_fr' => 'Conception de formulaires, déploiement mobile, collecte géolocalisée et export des données.',
                'description_en' => 'Form design, mobile deployment, geolocated collection and data export.',
                'objectives_fr' => 'Créer des formulaires fiables, collecter des données géolocalisées et préparer les exports pour analyse.',
                'objectives_en' => 'Create reliable forms, collect geolocated data and prepare exports for analysis.',
                'skills_fr' => 'KoboToolbox, KoboCollect, GPS, photos, logiques de saut, contraintes et export.',
                'skills_en' => 'KoboToolbox, KoboCollect, GPS, photos, skip logic, constraints and export.',
                'modalities_fr' => $modalitiesGeoFr,
                'modalities_en' => $modalitiesGeoEn,
                'image' => '/images/photo-field.jpg',
                'sort_order' => 30,
            ],
            [
                'department_id' => $geo->id,
                'training_category_id' => TrainingCategory::where('slug', 'collecte-gestion-donnees')->value('id'),
                'title_fr' => 'Conception de questionnaires et formulaires numériques',
                'title_en' => 'Design of questionnaires and digital forms',
                'description_fr' => 'Structuration de questionnaires, questions conditionnelles, validations et accompagnement des enquêteurs.',
                'description_en' => 'Questionnaire structuring, conditional questions, validation rules and surveyor support.',
                'objectives_fr' => 'Concevoir des outils de collecte clairs, cohérents et adaptés aux équipes de terrain.',
                'objectives_en' => 'Design clear, consistent collection tools adapted to field teams.',
                'skills_fr' => 'Rédaction de questions, logique de formulaire, contrôle qualité et préparation des données.',
                'skills_en' => 'Question writing, form logic, quality control and data preparation.',
                'modalities_fr' => $modalitiesGeoFr,
                'modalities_en' => $modalitiesGeoEn,
                'image' => '/images/photo-field.jpg',
                'sort_order' => 40,
            ],
            [
                'department_id' => $geo->id,
                'training_category_id' => TrainingCategory::where('slug', 'cartographie-sig-teledetection')->value('id'),
                'title_fr' => 'Télédétection et traitement d’images satellitaires',
                'title_en' => 'Remote sensing and satellite image processing',
                'description_fr' => 'Principes, prétraitement, classification, indices spectraux et suivi des changements.',
                'description_en' => 'Principles, preprocessing, classification, spectral indices and change monitoring.',
                'objectives_fr' => 'Comprendre la télédétection et produire des analyses spatiales à partir d’images satellitaires.',
                'objectives_en' => 'Understand remote sensing and produce spatial analyses from satellite imagery.',
                'skills_fr' => 'Images Landsat et Sentinel, classification, NDVI, NDWI, NDBI et détection de changements.',
                'skills_en' => 'Landsat and Sentinel imagery, classification, NDVI, NDWI, NDBI and change detection.',
                'modalities_fr' => $modalitiesGeoFr,
                'modalities_en' => $modalitiesGeoEn,
                'image' => '/images/photo-territory.jpg',
                'sort_order' => 50,
            ],
            [
                'department_id' => $geo->id,
                'training_category_id' => TrainingCategory::where('slug', 'analyse-spatiale')->value('id'),
                'title_fr' => 'Initiation à l’analyse spatiale',
                'title_en' => 'Introduction to spatial analysis',
                'description_fr' => 'Opérations spatiales, requêtes, zonages, distances, superpositions et aide à la décision.',
                'description_en' => 'Spatial operations, queries, zoning, distances, overlays and decision support.',
                'objectives_fr' => 'Mobiliser l’analyse spatiale pour répondre à des questions de planification et de gestion territoriale.',
                'objectives_en' => 'Use spatial analysis to answer planning and territorial management questions.',
                'skills_fr' => 'Géotraitement, couches raster et vectorielles, requêtes spatiales et interprétation des résultats.',
                'skills_en' => 'Geoprocessing, raster and vector layers, spatial queries and result interpretation.',
                'modalities_fr' => $modalitiesGeoFr,
                'modalities_en' => $modalitiesGeoEn,
                'image' => '/images/photo-training.jpg',
                'sort_order' => 60,
            ],
            [
                'department_id' => $web->id,
                'training_category_id' => TrainingCategory::where('slug', 'developpement-web')->value('id'),
                'title_fr' => 'Initiation au développement web : HTML5, CSS3 et JavaScript',
                'title_en' => 'Introduction to web development: HTML5, CSS3 and JavaScript',
                'description_fr' => 'Bases du développement front-end, structure de pages, mise en forme et interactions simples.',
                'description_en' => 'Front-end development basics, page structure, styling and simple interactions.',
                'objectives_fr' => 'Comprendre la structure du web et réaliser des pages simples en HTML5, CSS3 et JavaScript.',
                'objectives_en' => 'Understand web structure and build simple pages with HTML5, CSS3 and JavaScript.',
                'skills_fr' => 'HTML5, CSS3, JavaScript, responsive design et bonnes pratiques de base.',
                'skills_en' => 'HTML5, CSS3, JavaScript, responsive design and basic best practices.',
                'modalities_fr' => $modalitiesWebFr,
                'modalities_en' => $modalitiesWebEn,
                'image' => '/images/photo-web.jpg',
                'sort_order' => 70,
            ],
            [
                'department_id' => $web->id,
                'training_category_id' => TrainingCategory::where('slug', 'conception-sites-web')->value('id'),
                'title_fr' => 'Conception et développement de sites web responsives',
                'title_en' => 'Responsive website design and development',
                'description_fr' => 'Du besoin à la mise en ligne : structure, contenus, identité visuelle, formulaires et optimisation mobile.',
                'description_en' => 'From requirements to launch: structure, content, visual identity, forms and mobile optimization.',
                'objectives_fr' => 'Réaliser un site web responsive, clair et professionnel pour une organisation ou une activité.',
                'objectives_en' => 'Build a responsive, clear and professional website for an organization or activity.',
                'skills_fr' => 'Maquettes, HTML/CSS, formulaires, accessibilité, performance et tests mobiles.',
                'skills_en' => 'Mockups, HTML/CSS, forms, accessibility, performance and mobile testing.',
                'modalities_fr' => $modalitiesWebFr,
                'modalities_en' => $modalitiesWebEn,
                'image' => '/images/photo-contact.jpg',
                'sort_order' => 80,
            ],
            [
                'department_id' => $web->id,
                'training_category_id' => TrainingCategory::where('slug', 'developpement-web')->value('id'),
                'title_fr' => 'CMS et WordPress : gestion de sites web',
                'title_en' => 'CMS and WordPress: website management',
                'description_fr' => 'Installation, configuration, contenus, extensions, sécurité de base et maintenance de sites WordPress.',
                'description_en' => 'Installation, configuration, content, plugins, basic security and WordPress maintenance.',
                'objectives_fr' => 'Prendre en main WordPress pour créer et gérer un site sans dépendre entièrement d’un développeur.',
                'objectives_en' => 'Use WordPress to create and manage a website without fully relying on a developer.',
                'skills_fr' => 'Thèmes, pages, articles, médias, extensions, sauvegardes et bonnes pratiques.',
                'skills_en' => 'Themes, pages, posts, media, plugins, backups and best practices.',
                'modalities_fr' => $modalitiesWebFr,
                'modalities_en' => $modalitiesWebEn,
                'image' => '/images/photo-web.jpg',
                'sort_order' => 90,
            ],
            [
                'department_id' => $web->id,
                'training_category_id' => TrainingCategory::where('slug', 'developpement-web')->value('id'),
                'title_fr' => 'Bases de données et initiation au développement back-end',
                'title_en' => 'Databases and introduction to back-end development',
                'description_fr' => 'Modélisation, requêtes SQL, notions de back-end, API, authentification et sécurité.',
                'description_en' => 'Modeling, SQL queries, back-end concepts, APIs, authentication and security.',
                'objectives_fr' => 'Comprendre comment les données sont stockées, consultées et sécurisées dans une application web.',
                'objectives_en' => 'Understand how data is stored, queried and secured in a web application.',
                'skills_fr' => 'SQL, bases relationnelles, API REST, authentification, autorisation et bonnes pratiques.',
                'skills_en' => 'SQL, relational databases, REST APIs, authentication, authorization and best practices.',
                'modalities_fr' => $modalitiesWebFr,
                'modalities_en' => $modalitiesWebEn,
                'image' => '/images/photo-contact.jpg',
                'sort_order' => 100,
            ],
            [
                'department_id' => $web->id,
                'training_category_id' => TrainingCategory::where('slug', 'developpement-web')->value('id'),
                'title_fr' => 'Git, GitHub et bonnes pratiques de développement',
                'title_en' => 'Git, GitHub and development best practices',
                'description_fr' => 'Gestion de versions, collaboration, branches, commits, revue de code et sécurisation des projets web.',
                'description_en' => 'Version control, collaboration, branches, commits, code review and web project security.',
                'objectives_fr' => 'Travailler proprement sur un projet web, collaborer et sécuriser le code et les données.',
                'objectives_en' => 'Work cleanly on a web project, collaborate and secure code and data.',
                'skills_fr' => 'Git, GitHub, branches, pull requests, revue de code, secrets et bonnes pratiques.',
                'skills_en' => 'Git, GitHub, branches, pull requests, code review, secrets and best practices.',
                'modalities_fr' => $modalitiesWebFr,
                'modalities_en' => $modalitiesWebEn,
                'image' => '/images/photo-web.jpg',
                'sort_order' => 110,
            ],
            [
                'department_id' => $web->id,
                'training_category_id' => TrainingCategory::where('slug', 'conception-sites-web')->value('id'),
                'title_fr' => 'Projet web pratique encadré',
                'title_en' => 'Guided practical web project',
                'description_fr' => 'Accompagnement dans la réalisation d’un projet web réel ou simulé, du cahier des charges à la livraison.',
                'description_en' => 'Guidance in delivering a real or simulated web project, from requirements to handover.',
                'objectives_fr' => 'Mobiliser les compétences acquises pour concevoir, développer et présenter un projet web complet.',
                'objectives_en' => 'Apply acquired skills to design, develop and present a complete web project.',
                'skills_fr' => 'Cahier des charges, maquette, développement, tests, mise en ligne et restitution.',
                'skills_en' => 'Requirements, mockup, development, testing, deployment and presentation.',
                'modalities_fr' => $modalitiesWebFr,
                'modalities_en' => $modalitiesWebEn,
                'image' => '/images/photo-training.jpg',
                'sort_order' => 120,
            ],
        ];

        foreach ($trainings as $training) {
            Training::updateOrCreate(
                ['title_fr' => $training['title_fr'], 'department_id' => $training['department_id']],
                $training + ['is_published' => true]
            );
        }
    }
}
