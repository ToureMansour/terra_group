@extends('layouts.admin')

@section('title', __('admin.nav.services'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ __('admin.nav.services') }}</h3>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.services.create') }}">{{ __('admin.common.create') }}</a>
        </div>
        <div class="admin-panel-body">
            <div class="table-wrap"><table class="admin-table">
                <thead><tr><th>{{ __('admin.common.title_fr') }}</th><th>{{ __('site.common.department') }}</th><th>{{ __('site.common.category') }}</th><th>{{ __('admin.common.status') }}</th><th>{{ __('admin.common.actions') }}</th></tr></thead>
                <tbody>
                @forelse($services as $service)
                    <tr>
                        <td><strong>{{ $service->title_fr }}</strong><br><span class="muted">{{ $service->title_en }}</span></td>
                        <td>{{ $service->category?->department?->localized('name') }}</td>
                        <td>{{ $service->category?->localized('name') }}</td>
                        <td><span class="status status-{{ $service->is_published ? 'published' : 'draft' }}">{{ $service->is_published ? __('admin.common.published') : __('admin.common.draft') }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-light btn-sm" href="{{ route('admin.services.edit', $service) }}">{{ __('admin.common.edit') }}</a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" data-confirm="{{ __('admin.common.confirm_delete') }}">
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
            <div class="mt-2">{{ $services->links('public.partials.pagination') }}</div>
        </div>
    </div>
@endsection
