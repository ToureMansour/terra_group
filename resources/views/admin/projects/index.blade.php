@extends('layouts.admin')

@section('title', __('admin.nav.projects'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ __('admin.nav.projects') }}</h3>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.projects.create') }}">{{ __('admin.common.create') }}</a>
        </div>
        <div class="admin-panel-body">
            <div class="table-wrap"><table class="admin-table">
                <thead><tr><th></th><th>{{ __('admin.common.title_fr') }}</th><th>{{ __('site.common.department') }}</th><th>{{ __('admin.common.status') }}</th><th>{{ __('admin.common.actions') }}</th></tr></thead>
                <tbody>
                @forelse($projects as $project)
                    <tr>
                        <td><img class="thumb" src="{{ image_url($project->image, '/images/placeholder.svg') }}" alt=""></td>
                        <td><strong>{{ $project->title_fr }}</strong><br><span class="muted">{{ $project->title_en }}</span></td>
                        <td>{{ $project->department?->localized('name') }}</td>
                        <td><span class="status status-{{ $project->is_published ? 'published' : 'draft' }}">{{ $project->is_published ? __('admin.common.published') : __('admin.common.draft') }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-light btn-sm" href="{{ route('admin.projects.edit', $project) }}">{{ __('admin.common.edit') }}</a>
                                <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" data-confirm="{{ __('admin.common.confirm_delete') }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">{{ __('admin.common.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">{{ __('site.common.no_results') }}</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="mt-2">{{ $projects->links('public.partials.pagination') }}</div>
        </div>
    </div>
@endsection
