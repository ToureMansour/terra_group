<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\MediaService;

class ServiceController extends Controller
{
    public function __construct(private MediaService $media) {}

    public function index()
    {
        return view('admin.services.index', [
            'services' => Service::with('category.department')->latest()->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.services.form', [
            'service' => new Service,
            'categories' => ServiceCategory::with('department')->orderBy('department_id')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(ServiceRequest $request)
    {
        Service::create($this->payload($request));

        return redirect()->route('admin.services.index')->with('success', __('admin.flash.created'));
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', [
            'service' => $service,
            'categories' => ServiceCategory::with('department')->orderBy('department_id')->orderBy('sort_order')->get(),
        ]);
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $previousImage = $service->image;
        $service->update($this->payload($request));

        if ($previousImage !== $service->image) {
            $this->media->deletePathIfUnused($previousImage);
        }

        return redirect()->route('admin.services.index')->with('success', __('admin.flash.updated'));
    }

    public function destroy(Service $service)
    {
        $image = $service->image;
        $service->delete();
        $this->media->deletePathIfUnused($image);

        return redirect()->route('admin.services.index')->with('success', __('admin.flash.deleted'));
    }

    private function payload(ServiceRequest $request): array
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->media->store($request->file('image'), 'services', $request->user()->id)->path;
        }

        return $data;
    }
}
