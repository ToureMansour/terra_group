<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $geo = Department::where('slug', 'cartographie-sig-teledetection')->firstOrFail();
        $web = Department::where('slug', 'developpement-web')->firstOrFail();
        $comm = Department::where('slug', 'communication-graphisme')->firstOrFail();

        $projects = [
            [
                'department_id' => $geo->id,
                'project_category_id' => ProjectCategory::where('slug', 'cartographie-sig')->value('id'),
                'title_fr' => 'Plateforme de cartographie participative',
                'title_en' => 'Participatory mapping platform',
                'description_fr' => 'Exemple de projet : conception d’une plateforme web de cartographie participative mobilisant les données collectées sur le terrain et les visualisations SIG.',
                'description_en' => 'Example project: design of a participatory web mapping platform combining field-collected data and GIS visualizations.',
                'image' => '/images/photo-territory.jpg',
                'period_fr' => '2025',
                'period_en' => '2025',
                'sort_order' => 10,
            ],
            [
                'department_id' => $web->id,
                'project_category_id' => ProjectCategory::where('slug', 'developpement-web')->value('id'),
                'title_fr' => 'Refonte d’un site institutionnel',
                'title_en' => 'Institutional website redesign',
                'description_fr' => 'Exemple de projet : refonte complète d’un site institutionnel avec une interface responsive, un parcours de navigation simplifié et un back-office de gestion de contenus.',
                'description_en' => 'Example project: full redesign of an institutional website with a responsive interface, simplified navigation and a content management back-office.',
                'image' => '/images/photo-web.jpg',
                'period_fr' => '2025',
                'period_en' => '2025',
                'sort_order' => 20,
            ],
            [
                'department_id' => $comm->id,
                'project_category_id' => ProjectCategory::where('slug', 'communication-creation')->value('id'),
                'title_fr' => 'Campagne de communication environnementale',
                'title_en' => 'Environmental communication campaign',
                'description_fr' => 'Exemple de projet : identité visuelle, supports imprimés et contenus digitaux pour une campagne de sensibilisation environnementale.',
                'description_en' => 'Example project: visual identity, print materials and digital content for an environmental awareness campaign.',
                'image' => '/images/photo-design.jpg',
                'period_fr' => '2025',
                'period_en' => '2025',
                'sort_order' => 30,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['title_fr' => $project['title_fr'], 'department_id' => $project['department_id']],
                $project + ['is_published' => true]
            );
        }
    }
}
