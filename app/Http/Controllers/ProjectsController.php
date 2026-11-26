<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;

class ProjectsController extends Controller
{
    public function index(Request $request)
    {
        $departmentSlug = $request->query('department');
        $categorySlug = $request->query('category');

        $projects = Project::published()
            ->with(['department', 'category'])
            ->when($departmentSlug, fn ($query) => $query->whereHas(
                'department', fn ($department) => $department->where('slug', $departmentSlug)
            ))
            ->when($categorySlug, fn ($query) => $query->whereHas(
                'category', fn ($category) => $category->where('slug', $categorySlug)
            ))
            ->get();

        return view('public.projects', [
            'projects' => $projects,
            'departments' => Department::active()->get(['id', 'slug', 'name_fr', 'name_en']),
            'categories' => ProjectCategory::active()->get(),
            'selectedDepartment' => $departmentSlug,
            'selectedCategory' => $categorySlug,
        ]);
    }
}
