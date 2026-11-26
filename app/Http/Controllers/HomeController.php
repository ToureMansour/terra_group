<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Training;

class HomeController extends Controller
{
    public function index()
    {
        $departments = Department::active()
            ->with(['serviceCategories' => fn ($query) => $query->active()
                ->with(['services' => fn ($services) => $services->published()->limit(4)])])
            ->get();

        $featuredServices = $departments->flatMap(
            fn (Department $department) => $department->serviceCategories
                ->flatMap(fn (ServiceCategory $category) => $category->services
                    ->each(fn (Service $service) => $service->setRelation('category', $category->setRelation('department', $department))))
                ->take(2)
        );

        $trainings = Training::published()
            ->with(['department', 'category'])
            ->limit(4)
            ->get();

        $projects = Project::published()
            ->with(['department', 'category'])
            ->limit(3)
            ->get();

        return view('public.home', compact(
            'departments', 'featuredServices', 'trainings', 'projects'
        ));
    }
}
