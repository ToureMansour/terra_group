@extends('layouts.admin')

@section('title', __('admin.nav.news'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ __('admin.nav.news') }}</h3>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.news.create') }}">{{ __('admin.common.create') }}</a>
        </div>
        <div class="admin-panel-body">
            <div class="table-wrap"><table class="admin-table">
                <thead><tr><th></th><th>{{ __('admin.common.title_fr') }}</th><th>{{ __('admin.common.status') }}</th><th>{{ __('admin.common.actions') }}</th></tr></thead>
                <tbody>
                @forelse($posts as $post)
                    <tr>
                        <td><img class="thumb" src="{{ image_url($post->image, '/images/placeholder.svg') }}" alt=""></td>
                        <td><strong>{{ $post->title_fr }}</strong><br><span class="muted">{{ $post->title_en }}</span></td>
                        <td><span class="status status-{{ $post->status }}">{{ $post->status === 'published' ? __('admin.common.published') : __('admin.common.draft') }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-light btn-sm" href="{{ route('admin.news.edit', $post) }}">{{ __('admin.common.edit') }}</a>
                                <form method="POST" action="{{ route('admin.news.destroy', $post) }}" data-confirm="{{ __('admin.common.confirm_delete') }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">{{ __('admin.common.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">{{ __('site.common.no_results') }}</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="mt-2">{{ $posts->links('public.partials.pagination') }}</div>
        </div>
    </div>
@endsection
