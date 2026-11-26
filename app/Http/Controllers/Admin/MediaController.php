<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function __construct(private MediaService $mediaService) {}

    public function index()
    {
        return view('admin.media.index', [
            'media' => Media::with('uploader')->latest()->paginate(24),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:10'],
            'files.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        foreach ($request->file('files') as $file) {
            $this->mediaService->store($file, 'library', $request->user()->id);
        }

        return back()->with('success', __('admin.flash.uploaded'));
    }

    public function destroy(Media $media)
    {
        if (! $this->mediaService->delete($media)) {
            return back()->with('error', __('admin.flash.media_in_use'));
        }

        return back()->with('success', __('admin.flash.deleted'));
    }
}
