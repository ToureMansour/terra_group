<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'slug' => 'cartographie-sig-teledetection',
                'name_fr' => 'Cartographie, SIG, Télédétection et Renforcement des capacités',
                'name_en' => 'Mapping, GIS, Remote Sensing and Capacity Building',
                'manager_name' => 'GNANGNON Edmond',
                'manager_title_fr' => 'Responsable',
                'manager_title_en' => 'Head',
                'assistant_name' => 'Odette HOUNDAGNON',
                'support_team_fr' => 'Le Directeur des opérations assure un appui à la coordination et à la mise en œuvre des activités.',
                'support_team_en' => 'The Operations Director provides support for coordination and the implementation of activities.',
                'description_fr' => "Ce département accompagne les particuliers, étudiants, chercheurs, professionnels, entreprises, institutions, ONG et associations dans la collecte, le traitement, l'analyse, la gestion et la représentation des données géographiques et spatiales. Il transforme les données de terrain et les informations géographiques en outils d'aide à la décision, de planification, de suivi et de gestion des territoires.",
                'description_en' => 'This department supports individuals, students, researchers, professionals, companies, institutions, NGOs and associations in collecting, processing, analyzing, managing and representing geographic and spatial data. It turns field data and geographic information into tools for decision-making, planning, monitoring and territorial management.',
                'mission_fr' => "Fournir des solutions techniques en matière de collecte, de traitement, d'analyse, de gestion et de représentation des données géographiques et spatiales, tout en accompagnant le développement des compétences.",
                'mission_en' => 'To provide technical solutions for the collection, processing, analysis, management and representation of geographic and spatial data, while supporting skills development.',
                'image' => '/images/photo-territory.jpg',
                'sort_order' => 1,
            ],
            [
                'slug' => 'developpement-web',
                'name_fr' => 'Développement Web et Solutions numériques',
                'name_en' => 'Web Development and Digital Solutions',
                'manager_name' => 'TOURE Mansourou',
                'manager_title_fr' => 'Responsable',
                'manager_title_en' => 'Head',
                'assistant_name' => null,
                'support_team_fr' => null,
                'support_team_en' => null,
                'description_fr' => "Ce département conçoit, développe, déploie et maintient des solutions numériques adaptées aux entreprises, institutions, associations, organisations et particuliers. Il intervient dans la création de plateformes web, de sites internet, d'applications et d'outils numériques pour améliorer la visibilité, digitaliser les activités, optimiser les processus et faciliter les interactions.",
                'description_en' => 'This department designs, develops, deploys and maintains digital solutions tailored to businesses, institutions, associations, organizations and individuals. It creates web platforms, websites, applications and digital tools that improve visibility, digitize activities, optimize processes and facilitate interactions.',
                'mission_fr' => 'Concevoir, développer, déployer et maintenir des solutions numériques adaptées aux besoins des clients, avec un accent sur la qualité, la sécurité et la performance.',
                'mission_en' => 'To design, develop, deploy and maintain digital solutions tailored to client needs, with an emphasis on quality, security and performance.',
                'image' => '/images/photo-web.jpg',
                'sort_order' => 2,
            ],
            [
                'slug' => 'communication-graphisme',
                'name_fr' => 'Communication, Graphisme et Création visuelle',
                'name_en' => 'Communication, Graphic Design and Visual Creation',
                'manager_name' => null,
                'manager_title_fr' => 'Responsable à désigner officiellement',
                'manager_title_en' => 'Head to be officially appointed',
                'assistant_name' => null,
                'support_team_fr' => null,
                'support_team_en' => null,
                'description_fr' => "Ce département développe, valorise et promeut l'image de marque de TERRA Group ainsi que celle de ses clients et partenaires à travers des stratégies de communication adaptées et des supports visuels professionnels.",
                'description_en' => "This department develops, enhances and promotes TERRA Group's brand image as well as those of its clients and partners through tailored communication strategies and professional visual materials.",
                'mission_fr' => "Développer, valoriser et promouvoir l'image de marque de TERRA Group et de ses clients grâce à des créations graphiques, une communication digitale et des supports institutionnels de qualité.",
                'mission_en' => "To develop, enhance and promote TERRA Group's brand image and those of its clients through quality graphic creations, digital communication and institutional materials.",
                'image' => '/images/photo-design.jpg',
                'sort_order' => 3,
            ],
        ];

        foreach ($departments as $data) {
            Department::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
