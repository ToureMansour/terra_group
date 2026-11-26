<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainingRequest;
use App\Models\Department;
use App\Models\Training;
use App\Models\TrainingCategory;
use App\Services\MediaService;

class TrainingController extends Controller
{
    public function __construct(private MediaService $media) {}

    public function index()
    {
        return view('admin.trainings.index', [
            'trainings' => Training::with(['department', 'category'])->latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.trainings.form', [
            'training' => new Training,
            'categories' => TrainingCategory::active()->get(),
            'departments' => Department::active()->get(),
        ]);
    }

    public function store(TrainingRequest $request)
    {
        Training::create($this->payload($request));

        return redirect()->route('admin.trainings.index')->with('success', __('admin.flash.created'));
    }

    public function edit(Training $training)
    {
        return view('admin.trainings.form', [
            'training' => $training,
            'categories' => TrainingCategory::active()->get(),
            'departments' => Department::active()->get(),
        ]);
    }

    public function update(TrainingRequest $request, Training $training)
    {
        $previousImage = $training->image;
        $training->update($this->payload($request));

        if ($previousImage !== $training->image) {
            $this->media->deletePathIfUnused($previousImage);
        }

        return redirect()->route('admin.trainings.index')->with('success', __('admin.flash.updated'));
    }

    public function destroy(Training $training)
    {
        $image = $training->image;
        $training->delete();
        $this->media->deletePathIfUnused($image);

        return redirect()->route('admin.trainings.index')->with('success', __('admin.flash.deleted'));
    }

    private function payload(TrainingRequest $request): array
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->media->store($request->file('image'), 'trainings', $request->user()->id)->path;
        }

        return $data;
    }
}
