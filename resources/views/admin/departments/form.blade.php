@extends('layouts.admin')

@section('title', $department->exists ? __('admin.common.edit').' — '.$department->name_fr : __('admin.common.create'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head"><h3>{{ $department->exists ? __('admin.common.edit') : __('admin.common.create') }}</h3></div>
        <div class="admin-panel-body">
            <form method="POST" action="{{ $department->exists ? route('admin.departments.update', $department) : route('admin.departments.store') }}" enctype="multipart/form-data">
                @csrf
                @if($department->exists) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field"><label>Slug</label><input name="slug" value="{{ old('slug', $department->slug) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.sort_order') }}</label><input name="sort_order" type="number" min="0" value="{{ old('sort_order', $department->sort_order ?? 0) }}"></div>
                    <div class="field"><label>{{ __('admin.common.name_fr') }}</label><input name="name_fr" value="{{ old('name_fr', $department->name_fr) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.name_en') }}</label><input name="name_en" value="{{ old('name_en', $department->name_en) }}" required></div>
                    <div class="field"><label>{{ __('site.about.manager') }} (nom)</label><input name="manager_name" value="{{ old('manager_name', $department->manager_name) }}"></div>
                    <div class="field"><label>{{ __('site.about.manager') }} (FR)</label><input name="manager_title_fr" value="{{ old('manager_title_fr', $department->manager_title_fr) }}"></div>
                    <div class="field"><label>{{ __('site.about.manager') }} (EN)</label><input name="manager_title_en" value="{{ old('manager_title_en', $department->manager_title_en) }}"></div>
                    <div class="field"><label>{{ __('site.about.assistant') }}</label><input name="assistant_name" value="{{ old('assistant_name', $department->assistant_name) }}"></div>
                    <div class="field"><label>{{ __('admin.common.description_fr') }}</label><textarea name="description_fr" required>{{ old('description_fr', $department->description_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.description_en') }}</label><textarea name="description_en" required>{{ old('description_en', $department->description_en) }}</textarea></div>
                    <div class="field"><label>{{ __('site.about.mission_title') }} (FR)</label><textarea name="mission_fr" required>{{ old('mission_fr', $department->mission_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('site.about.mission_title') }} (EN)</label><textarea name="mission_en" required>{{ old('mission_en', $department->mission_en) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.image') }}</label><input name="image" type="file" accept="image/jpeg,image/png,image/webp"></div>
                    <div class="field"><label>{{ __('admin.common.active') }}</label><select name="is_active"><option value="1" @selected(old('is_active', $department->is_active ?? true))>Oui</option><option value="0" @selected(!old('is_active', $department->is_active ?? true))>Non</option></select></div>
                    <div class="field"><label>{{ __('admin.common.support_team') }}</label><textarea name="support_team_fr">{{ old('support_team_fr', $department->support_team_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.support_team') }} EN</label><textarea name="support_team_en">{{ old('support_team_en', $department->support_team_en) }}</textarea></div>
                </div>
                <div class="actions mt-2">
                    <button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button>
                    <a class="btn btn-light" href="{{ route('admin.departments.index') }}">{{ __('admin.common.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
