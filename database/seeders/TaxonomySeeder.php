<?php

namespace Database\Seeders;

use App\Models\NewsCategory;
use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class TaxonomySeeder extends Seeder
{
    public function run(): void
    {
        $projectCategories = [
            ['name_fr' => 'Cartographie et SIG', 'name_en' => 'Mapping and GIS', 'slug' => 'cartographie-sig'],
            ['name_fr' => 'Télédétection', 'name_en' => 'Remote sensing', 'slug' => 'teledetection'],
            ['name_fr' => 'Développement web', 'name_en' => 'Web development', 'slug' => 'developpement-web'],
            ['name_fr' => 'Communication et création', 'name_en' => 'Communication and design', 'slug' => 'communication-creation'],
            ['name_fr' => 'Formation', 'name_en' => 'Training', 'slug' => 'formation'],
        ];

        $newsCategories = [
            ['name_fr' => 'Actualité', 'name_en' => 'News', 'slug' => 'actualite'],
            ['name_fr' => 'Projet', 'name_en' => 'Project', 'slug' => 'projet'],
            ['name_fr' => 'Formation', 'name_en' => 'Training', 'slug' => 'formation'],
            ['name_fr' => 'Événement', 'name_en' => 'Event', 'slug' => 'evenement'],
        ];

        foreach ($projectCategories as $category) {
            ProjectCategory::updateOrCreate(['slug' => $category['slug']], $category + ['is_active' => true]);
        }

        foreach ($newsCategories as $category) {
            NewsCategory::updateOrCreate(['slug' => $category['slug']], $category + ['is_active' => true]);
        }
    }
}
