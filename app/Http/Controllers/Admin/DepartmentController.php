<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use App\Services\MediaService;

class DepartmentController extends Controller
{
    public function __construct(private MediaService $media) {}

    public function index()
    {
        return view('admin.departments.index', [
            'departments' => Department::withCount('serviceCategories')->orderBy('sort_order')->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.departments.form', ['department' => new Department]);
    }

    public function store(DepartmentRequest $request)
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->media->store($request->file('image'), 'departments', $request->user()->id)->path;
        }

        Department::create($data);

        return redirect()->route('admin.departments.index')->with('success', __('admin.flash.created'));
    }

    public function edit(Department $department)
    {
        return view('admin.departments.form', compact('department'));
    }

    public function update(DepartmentRequest $request, Department $department)
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->media->store($request->file('image'), 'departments', $request->user()->id)->path;
        }

        $previousImage = $department->image;
        $department->update($data);

        if ($previousImage !== $department->image) {
            $this->media->deletePathIfUnused($previousImage);
        }

        return redirect()->route('admin.departments.index')->with('success', __('admin.flash.updated'));
    }

    public function destroy(Department $department)
    {
        $hasContent = $department->serviceCategories()->exists()
            || $department->trainings()->exists()
            || $department->projects()->exists()
            || $department->contactMessages()->exists();

        if ($hasContent) {
            return back()->with('error', __('admin.flash.department_in_use'));
        }

        $image = $department->image;
        $department->delete();
        $this->media->deletePathIfUnused($image);

        return redirect()->route('admin.departments.index')->with('success', __('admin.flash.deleted'));
    }
}
