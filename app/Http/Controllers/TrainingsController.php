<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Training;
use App\Models\TrainingCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TrainingsController extends Controller
{
    public function index(Request $request)
    {
        $departmentSlug = $request->query('department');

        $trainings = Training::published()
            ->with(['department', 'category'])
            ->when($departmentSlug, fn ($query) => $query->whereHas(
                'department', fn ($department) => $department->where('slug', $departmentSlug)
            ))
            ->get();

        return view('public.trainings', [
            'trainings' => $trainings,
            'categories' => TrainingCategory::active()->get(),
            'departments' => Department::active()->get(['id', 'slug', 'name_fr', 'name_en']),
            'selectedDepartment' => $departmentSlug,
        ]);
    }

    public function show(string $locale, Training $training): View
    {
        abort_unless($training->is_published, 404);

        $training->load(['department', 'category']);

        return view('public.trainings.show', compact('training'));
    }
}
