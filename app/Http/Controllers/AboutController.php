<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\TeamMember;

class AboutController extends Controller
{
    public function index()
    {
        $departments = Department::active()
            ->with(['serviceCategories' => fn ($query) => $query->active()
                ->withCount(['services' => fn ($services) => $services->published()])])
            ->get();

        $teamPreview = TeamMember::active()
            ->with('department')
            ->take(3)
            ->get();

        return view('public.about', compact('departments', 'teamPreview'));
    }
}
