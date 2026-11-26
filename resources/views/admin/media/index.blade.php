@extends('layouts.admin')

@section('title', __('admin.nav.media'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ __('admin.nav.media') }}</h3>
        </div>
        <div class="admin-panel-body">
            <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="form-grid mb-3">
                @csrf
                <div class="field full">
                    <label>{{ __('admin.common.image') }} (JPG, PNG, WebP — 4 Mo max)</label>
                    <input name="files[]" type="file" accept="image/jpeg,image/png,image/webp" multiple required>
                </div>
                <div class="field"><button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button></div>
            </form>

            @if($media->isNotEmpty())
                <div class="media-grid">
                    @foreach($media as $item)
                        <div class="media-item">
                            <img src="{{ $item->url() }}" alt="{{ $item->name }}" loading="lazy">
                            <div>
                                <strong title="{{ $item->name }}">{{ $item->name }}</strong>
                                <span>{{ $item->created_at?->format('d/m/Y') }} — {{ number_format(($item->size ?? 0) / 1024, 0) }} Ko</span>
                                <form method="POST" action="{{ route('admin.media.destroy', $item) }}" data-confirm="{{ __('admin.common.confirm_delete') }}" class="mt-1">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">{{ __('admin.common.delete') }}</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2">{{ $media->links('public.partials.pagination') }}</div>
            @else
                <div class="empty-state"><p>{{ __('site.common.no_results') }}</p></div>
            @endif
        </div>
    </div>
@endsection
