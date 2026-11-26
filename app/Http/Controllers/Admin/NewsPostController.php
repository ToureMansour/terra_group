<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\NewsCategory;
use App\Models\NewsPost;
use App\Services\MediaService;
use Illuminate\Support\Str;

class NewsPostController extends Controller
{
    public function __construct(private MediaService $media) {}

    public function index()
    {
        return view('admin.news.index', [
            'posts' => NewsPost::with('category')->latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.news.form', [
            'post' => new NewsPost,
            'categories' => NewsCategory::active()->get(),
        ]);
    }

    public function store(NewsRequest $request)
    {
        $data = $this->payload($request);
        $data['slug_fr'] = $this->uniqueSlug($data['slug_fr'] ?: $data['title_fr'], 'slug_fr');
        $data['slug_en'] = $this->uniqueSlug($data['slug_en'] ?: $data['title_en'], 'slug_en');

        if ($data['status'] === 'published' && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now();
        }

        NewsPost::create($data);

        return redirect()->route('admin.news.index')->with('success', __('admin.flash.created'));
    }

    public function edit(NewsPost $newsPost)
    {
        return view('admin.news.form', [
            'post' => $newsPost,
            'categories' => NewsCategory::active()->get(),
        ]);
    }

    public function update(NewsRequest $request, NewsPost $newsPost)
    {
        $data = $this->payload($request, $newsPost);

        if ($data['status'] === 'published' && blank($data['published_at'] ?? null) && blank($newsPost->published_at)) {
            $data['published_at'] = now();
        }

        $previousImage = $newsPost->image;
        $newsPost->update($data);

        if ($previousImage !== $newsPost->image) {
            $this->media->deletePathIfUnused($previousImage);
        }

        return redirect()->route('admin.news.index')->with('success', __('admin.flash.updated'));
    }

    public function destroy(NewsPost $newsPost)
    {
        $image = $newsPost->image;
        $newsPost->delete();
        $this->media->deletePathIfUnused($image);

        return redirect()->route('admin.news.index')->with('success', __('admin.flash.deleted'));
    }

    private function payload(NewsRequest $request, ?NewsPost $post = null): array
    {
        $data = $request->validated();
        unset($data['image']);

        $data['slug_fr'] = $data['slug_fr'] ?: Str::slug($data['title_fr']);
        $data['slug_en'] = $data['slug_en'] ?: Str::slug($data['title_en']);

        if ($post) {
            $data['slug_fr'] = $this->uniqueSlug($data['slug_fr'], 'slug_fr', $post->id);
            $data['slug_en'] = $this->uniqueSlug($data['slug_en'], 'slug_en', $post->id);
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->media->store($request->file('image'), 'news', $request->user()->id)->path;
        } elseif ($post) {
            unset($data['image']);
        }

        return $data;
    }

    private function uniqueSlug(string $title, string $column, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title) ?: 'actualite';
        $candidate = $slug;
        $i = 2;

        while (NewsPost::query()->where($column, $candidate)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $candidate = $slug.'-'.$i;
            $i++;
        }

        return $candidate;
    }
}
