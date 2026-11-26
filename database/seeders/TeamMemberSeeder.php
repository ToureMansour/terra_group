<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $cartography = Department::where('slug', 'cartographie-sig-teledetection')->first();
        $web = Department::where('slug', 'developpement-web')->first();

        $members = [
            [
                'department_id' => null,
                'name' => 'TCHOBO Ariel',
                'role_fr' => 'Président-Directeur Général',
                'role_en' => 'Chief Executive Officer',
                'photo' => '/images/tchobo-ariel.jpeg',
                'sort_order' => 1,
            ],
            [
                'department_id' => null,
                'name' => 'ASSOU Tite-Josué',
                'role_fr' => 'Directeur des opérations',
                'role_en' => 'Chief Operating Officer',
                'photo' => '/images/assou-josue.jpeg',
                'sort_order' => 2,
            ],
            [
                'department_id' => $cartography?->id,
                'name' => 'GNANGNON Edmond',
                'role_fr' => 'Responsable du département Cartographie, SIG et Télédétection',
                'role_en' => 'Head of Mapping, GIS and Remote Sensing department',
                'photo' => '/images/gnangnon-edmond.jpeg',
                'sort_order' => 3,
            ],
            [
                'department_id' => $cartography?->id,
                'name' => 'Odette HOUNDAGNON',
                'role_fr' => 'Assistante du responsable du département Cartographie, formatrice en KoboCollect, gestionnaire des comptes',
                'role_en' => 'Assistant to the Head of Mapping, KoboCollect trainer, accounts manager',
                'photo' => '/images/odette-houndagnon.jpeg',
                'sort_order' => 4,
            ],
            [
                'department_id' => $web?->id,
                'name' => 'SOULEYMANE Mansour Touré',
                'role_fr' => 'Responsable du département Développement Web',
                'role_en' => 'Head of Web Development department',
                'photo' => '/images/souleymane-mansour-toure.jpeg',
                'sort_order' => 5,
            ],
        ];

        TeamMember::query()
            ->whereNotIn('name', array_column($members, 'name'))
            ->orWhereNull('name')
            ->delete();

        foreach ($members as $data) {
            TeamMember::updateOrCreate(['name' => $data['name']], $data + ['is_active' => true]);
        }
    }
}
