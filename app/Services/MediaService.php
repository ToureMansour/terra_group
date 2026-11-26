<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Media;
use App\Models\NewsPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Training;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function store(UploadedFile $file, ?string $directory = 'media', ?int $userId = null): Media
    {
        $directory = trim($directory ?: 'media', '/');
        $extension = strtolower($file->extension() ?: 'jpg');
        $filename = Str::uuid()->toString().'.'.$extension;
        $path = $file->storeAs($directory, $filename, 'public_direct');

        return Media::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => $userId,
        ]);
    }

    public function delete(Media $media): bool
    {
        if ($this->pathIsUsed($media->path)) {
            return false;
        }

        Storage::disk('public_direct')->delete($media->path);
        $media->delete();

        return true;
    }

    public function deletePathIfUnused(?string $path): bool
    {
        if (blank($path)) {
            return false;
        }

        $media = Media::query()->where('path', trim($path))->first();

        return $media ? $this->delete($media) : false;
    }

    public function pathIsUsed(string $path): bool
    {
        $path = trim($path);

        if ($path === '') {
            return false;
        }

        /** @var array<class-string<Model>, string> $imageColumns */
        $imageColumns = [
            Department::class => 'image',
            ServiceCategory::class => 'image',
            Service::class => 'image',
            Training::class => 'image',
            Project::class => 'image',
            NewsPost::class => 'image',
            TeamMember::class => 'photo',
            Setting::class => 'value',
        ];

        foreach ($imageColumns as $model => $column) {
            if ($model::query()->where($column, $path)->exists()) {
                return true;
            }
        }

        return Project::query()->whereNotNull('gallery')->get()
            ->contains(fn (Project $project) => in_array($path, $project->gallery ?? [], true));
    }
}
