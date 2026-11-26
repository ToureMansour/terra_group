@extends('layouts.admin')

@section('title', $service->exists ? __('admin.common.edit') : __('admin.common.create'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head"><h3>{{ $service->exists ? __('admin.common.edit') : __('admin.common.create') }}</h3></div>
        <div class="admin-panel-body">
            <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data">
                @csrf
                @if($service->exists) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field">
                        <label>{{ __('site.common.category') }} / {{ __('site.common.department') }}</label>
                        <select name="service_category_id" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('service_category_id', $service->service_category_id) == $category->id)>
                                    {{ $category->department?->localized('name') }} — {{ $category->localized('name') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label>{{ __('admin.common.sort_order') }}</label><input name="sort_order" type="number" min="0" value="{{ old('sort_order', $service->sort_order ?? 0) }}"></div>
                    <div class="field"><label>{{ __('admin.common.title_fr') }}</label><input name="title_fr" value="{{ old('title_fr', $service->title_fr) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.title_en') }}</label><input name="title_en" value="{{ old('title_en', $service->title_en) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.description_fr') }}</label><textarea name="description_fr">{{ old('description_fr', $service->description_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.description_en') }}</label><textarea name="description_en">{{ old('description_en', $service->description_en) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.image') }}</label><input name="image" type="file" accept="image/jpeg,image/png,image/webp"></div>
                    <div class="field"><label>{{ __('admin.common.published') }}</label><select name="is_published"><option value="1" @selected(old('is_published', $service->is_published ?? true))>Oui</option><option value="0" @selected(!old('is_published', $service->is_published ?? true))>Non</option></select></div>
                </div>
                <div class="actions mt-2">
                    <button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button>
                    <a class="btn btn-light" href="{{ route('admin.services.index') }}">{{ __('admin.common.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
