@extends('layouts.admin')

@section('title', $member->exists ? __('admin.common.edit').' — '.($member->name ?: $member->role_fr) : __('admin.nav.members'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head"><h3>{{ $member->exists ? __('admin.common.edit') : __('admin.common.create') }}</h3></div>
        <div class="admin-panel-body">
            <form method="POST" action="{{ $member->exists ? route('admin.members.update', $member) : route('admin.members.store') }}" enctype="multipart/form-data">
                @csrf
                @if($member->exists) @method('PUT') @endif
                <div class="form-grid">
                    <div class="field"><label>{{ __('admin.common.name') }}</label><input name="name" value="{{ old('name', $member->name) }}"></div>
                    <div class="field">
                        <label>{{ __('admin.common.department') }}</label>
                        <select name="department_id">
                            <option value="">{{ __('admin.common.none') }}</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" @selected((string) old('department_id', $member->department_id) === (string) $department->id)>{{ $department->name_fr }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label>{{ __('admin.common.role') }} (FR)</label><input name="role_fr" value="{{ old('role_fr', $member->role_fr) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.role') }} (EN)</label><input name="role_en" value="{{ old('role_en', $member->role_en) }}" required></div>
                    <div class="field"><label>{{ __('admin.common.bio') }} (FR)</label><textarea name="bio_fr">{{ old('bio_fr', $member->bio_fr) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.bio') }} (EN)</label><textarea name="bio_en">{{ old('bio_en', $member->bio_en) }}</textarea></div>
                    <div class="field"><label>{{ __('admin.common.image') }}</label><input name="photo" type="file" accept="image/jpeg,image/png,image/webp"></div>
                    <div class="field"><label>{{ __('admin.common.sort_order') }}</label><input name="sort_order" type="number" min="0" value="{{ old('sort_order', $member->sort_order ?? 0) }}"></div>
                    <div class="field"><label>{{ __('admin.common.active') }}</label><select name="is_active"><option value="1" @selected(old('is_active', $member->is_active ?? true))>Oui</option><option value="0" @selected(!old('is_active', $member->is_active ?? true))>Non</option></select></div>
                </div>
                <div class="actions mt-2">
                    <button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button>
                    <a class="btn btn-light" href="{{ route('admin.members.index') }}">{{ __('admin.common.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
