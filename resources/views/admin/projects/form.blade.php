@extends('layouts.admin')

@section('title', $project->exists ? __('admin.common.edit') : __('admin.common.create'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head"><h3>{{ $project->exists ? __('admin.common.edit') : __('admin.common.create') }}</h3></div>
        <div class="admin-panel-body">
            <form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data">
                @csrf
                @if($project->exists) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field">
                        <label>{{ __('site.common.category') }}</label>
                        <select name="project_category_id"><option value="">—</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('project_category_id', $project->project_category_id) == $category->id)>{{ $category->localized('name') }}</option>@endforeach</select>
                    </div>
                    <div class="field">
                        <label>{{ __('site.common.department') }}</label>
                        <select name="department_id"><option value="">—</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(old('department_id', $project->department_id) == $department->id)>{{ $department->localized('name') }}</option>@endforeach</select>
                    </div>
                    <div class="field"><label>{{ __('admin.common.title_fr') }}</label><input name="title_fr" value="{{ old('title_fr', $project->title_fr) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.title_en') }}</label><input name="title_en" value="{{ old('title_en', $project->title_en) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.description_fr') }}</label><textarea name="description_fr">{{ old('description_fr', $project->description_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.description_en') }}</label><textarea name="description_en">{{ old('description_en', $project->description_en) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.image') }}</label><input name="image" type="file" accept="image/jpeg,image/png,image/webp"></div>
                    <div class="field"><label>{{ __('site.projects.period') }} (FR)</label><input name="period_fr" value="{{ old('period_fr', $project->period_fr) }}"></div>
                    <div class="field"><label>{{ __('site.projects.period') }} (EN)</label><input name="period_en" value="{{ old('period_en', $project->period_en) }}"></div>
                    <div class="field"><label>{{ __('admin.common.sort_order') }}</label><input name="sort_order" type="number" min="0" value="{{ old('sort_order', $project->sort_order ?? 0) }}"></div>
                    <div class="field"><label>{{ __('admin.common.published') }}</label><select name="is_published"><option value="1" @selected(old('is_published', $project->is_published ?? true))>Oui</option><option value="0" @selected(!old('is_published', $project->is_published ?? true))>Non</option></select></div>
                    <div class="field full">
                        <label>{{ __('admin.common.gallery') }}</label>
                        <input name="gallery[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                        @if(!empty($project->gallery))
                            <div class="tag-row mt-1">
                                @foreach($project->gallery as $path)<span class="tag">{{ basename($path) }}</span>@endforeach
                            </div>
                        @endif
                    </div>
                </div>
                <div class="actions mt-2">
                    <button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button>
                    <a class="btn btn-light" href="{{ route('admin.projects.index') }}">{{ __('admin.common.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
