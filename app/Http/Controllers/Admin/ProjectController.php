<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Department;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Services\MediaService;

class ProjectController extends Controller
{
    public function __construct(private MediaService $media) {}

    public function index()
    {
        return view('admin.projects.index', [
            'projects' => Project::with(['department', 'category'])->latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.projects.form', [
            'project' => new Project,
            'categories' => ProjectCategory::active()->get(),
            'departments' => Department::active()->get(),
        ]);
    }

    public function store(ProjectRequest $request)
    {
        Project::create($this->payload($request));

        return redirect()->route('admin.projects.index')->with('success', __('admin.flash.created'));
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', [
            'project' => $project,
            'categories' => ProjectCategory::active()->get(),
            'departments' => Department::active()->get(),
        ]);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $previousPaths = array_merge(array_filter([$project->image]), $project->gallery ?? []);
        $project->update($this->payload($request));
        $currentPaths = array_merge(array_filter([$project->image]), $project->gallery ?? []);

        foreach (array_diff($previousPaths, $currentPaths) as $path) {
            $this->media->deletePathIfUnused($path);
        }

        return redirect()->route('admin.projects.index')->with('success', __('admin.flash.updated'));
    }

    public function destroy(Project $project)
    {
        $paths = array_merge(
            array_filter([$project->image]),
            $project->gallery ?? []
        );

        $project->delete();

        foreach ($paths as $path) {
            $this->media->deletePathIfUnused($path);
        }

        return redirect()->route('admin.projects.index')->with('success', __('admin.flash.deleted'));
    }

    private function payload(ProjectRequest $request): array
    {
        $data = $request->validated();
        unset($data['image'], $data['gallery']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->media->store($request->file('image'), 'projects', $request->user()->id)->path;
        }

        if ($request->hasFile('gallery')) {
            $data['gallery'] = collect($request->file('gallery'))
                ->filter()
                ->map(fn ($file) => $this->media->store($file, 'projects/gallery', $request->user()->id)->path)
                ->values()
                ->all();
        }

        return $data;
    }
}
