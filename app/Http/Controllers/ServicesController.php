<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class ServicesController extends Controller
{
    public function index(Request $request)
    {
        $departmentSlug = $request->query('department');

        $departments = Department::active()
            ->when($departmentSlug, fn ($query) => $query->where('slug', $departmentSlug))
            ->with(['serviceCategories' => fn ($query) => $query->active()
                ->with(['services' => fn ($services) => $services->published()])])
            ->get();

        return view('public.services', [
            'departments' => $departments,
            'allDepartments' => Department::active()->get(['id', 'slug', 'name_fr', 'name_en']),
            'selectedDepartment' => $departmentSlug,
        ]);
    }
}
