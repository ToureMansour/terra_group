<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DepartmentSeeder::class,
            TeamMemberSeeder::class,
            ServiceCatalogSeeder::class,
            TrainingSeeder::class,
            TaxonomySeeder::class,
            ProjectSeeder::class,
            SettingsSeeder::class,
        ]);
    }
}
