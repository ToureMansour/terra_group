@extends('layouts.admin')

@section('title', $post->exists ? __('admin.common.edit') : __('admin.common.create'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head"><h3>{{ $post->exists ? __('admin.common.edit') : __('admin.common.create') }}</h3></div>
        <div class="admin-panel-body">
            <form method="POST" action="{{ $post->exists ? route('admin.news.update', $post) : route('admin.news.store') }}" enctype="multipart/form-data">
                @csrf
                @if($post->exists) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field">
                        <label>{{ __('site.news.category') }}</label>
                        <select name="news_category_id"><option value="">—</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('news_category_id', $post->news_category_id) == $category->id)>{{ $category->localized('name') }}</option>@endforeach</select>
                    </div>
                    <div class="field"><label>{{ __('admin.common.author') }}</label><input name="author_name" value="{{ old('author_name', $post->author_name) }}"></div>
                    <div class="field"><label>{{ __('admin.common.title_fr') }}</label><input name="title_fr" value="{{ old('title_fr', $post->title_fr) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.title_en') }}</label><input name="title_en" value="{{ old('title_en', $post->title_en) }}" required></div>
                    <div class="field"><label>Slug FR</label><input name="slug_fr" value="{{ old('slug_fr', $post->slug_fr) }}" placeholder="auto"></div>
                    <div class="field"><label>Slug EN</label><input name="slug_en" value="{{ old('slug_en', $post->slug_en) }}" placeholder="auto"></div>
                    <div class="field"><label>Résumé (FR)</label><textarea name="excerpt_fr">{{ old('excerpt_fr', $post->excerpt_fr) }}</textarea></div>
                    <div class="field"><label>Résumé (EN)</label><textarea name="excerpt_en">{{ old('excerpt_en', $post->excerpt_en) }}</textarea></div>
                    <div class="field"><label>Contenu (FR)</label><textarea name="content_fr" style="min-height:180px">{{ old('content_fr', $post->content_fr) }}</textarea></div>
                    <div class="field"><label>Contenu (EN)</label><textarea name="content_en" style="min-height:180px">{{ old('content_en', $post->content_en) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.image') }}</label><input name="image" type="file" accept="image/jpeg,image/png,image/webp"></div>
                    <div class="field">
                        <label>{{ __('admin.common.status') }}</label>
                        <select name="status">
                            <option value="draft" @selected(old('status', $post->status ?? 'draft') === 'draft')>{{ __('admin.common.draft') }}</option>
                            <option value="published" @selected(old('status', $post->status ?? 'draft') === 'published')>{{ __('admin.common.published') }}</option>
                        </select>
                    </div>
                    <div class="field"><label>Date de publication</label><input name="published_at" type="datetime-local" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"></div>
                </div>
                <div class="actions mt-2">
                    <button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button>
                    <a class="btn btn-light" href="{{ route('admin.news.index') }}">{{ __('admin.common.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
