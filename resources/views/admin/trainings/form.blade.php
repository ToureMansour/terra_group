@extends('layouts.admin')

@section('title', $training->exists ? __('admin.common.edit') : __('admin.common.create'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head"><h3>{{ $training->exists ? __('admin.common.edit') : __('admin.common.create') }}</h3></div>
        <div class="admin-panel-body">
            <form method="POST" action="{{ $training->exists ? route('admin.trainings.update', $training) : route('admin.trainings.store') }}" enctype="multipart/form-data">
                @csrf
                @if($training->exists) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field">
                        <label>{{ __('site.common.department') }}</label>
                        <select name="department_id">
                            <option value="">—</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" @selected(old('department_id', $training->department_id) == $department->id)>{{ $department->localized('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label>{{ __('site.common.category') }}</label>
                        <select name="training_category_id">
                            <option value="">—</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('training_category_id', $training->training_category_id) == $category->id)>{{ $category->localized('name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label>{{ __('admin.common.title_fr') }}</label><input name="title_fr" value="{{ old('title_fr', $training->title_fr) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.title_en') }}</label><input name="title_en" value="{{ old('title_en', $training->title_en) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.description_fr') }}</label><textarea name="description_fr">{{ old('description_fr', $training->description_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.description_en') }}</label><textarea name="description_en">{{ old('description_en', $training->description_en) }}</textarea></div>
                    <div class="field"><label>{{ __('site.trainings.objectives') }} (FR)</label><textarea name="objectives_fr">{{ old('objectives_fr', $training->objectives_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('site.trainings.objectives') }} (EN)</label><textarea name="objectives_en">{{ old('objectives_en', $training->objectives_en) }}</textarea></div>
                    <div class="field"><label>{{ __('site.trainings.skills') }} (FR)</label><textarea name="skills_fr">{{ old('skills_fr', $training->skills_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('site.trainings.skills') }} (EN)</label><textarea name="skills_en">{{ old('skills_en', $training->skills_en) }}</textarea></div>
                    <div class="field"><label>{{ __('site.trainings.modalities') }} (FR)</label><textarea name="modalities_fr">{{ old('modalities_fr', $training->modalities_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('site.trainings.modalities') }} (EN)</label><textarea name="modalities_en">{{ old('modalities_en', $training->modalities_en) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.image') }}</label><input name="image" type="file" accept="image/jpeg,image/png,image/webp"></div>
                    <div class="field"><label>{{ __('admin.common.sort_order') }}</label><input name="sort_order" type="number" min="0" value="{{ old('sort_order', $training->sort_order ?? 0) }}"></div>
                    <div class="field"><label>{{ __('admin.common.published') }}</label><select name="is_published"><option value="1" @selected(old('is_published', $training->is_published ?? true))>Oui</option><option value="0" @selected(!old('is_published', $training->is_published ?? true))>Non</option></select></div>
                    <div class="field"><label>Date de publication</label><input name="published_at" type="datetime-local" value="{{ old('published_at', optional($training->published_at)->format('Y-m-d\TH:i')) }}"></div>
                </div>
                <div class="actions mt-2">
                    <button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button>
                    <a class="btn btn-light" href="{{ route('admin.trainings.index') }}">{{ __('admin.common.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
