@extends('layouts.admin')

@section('title', __('admin.nav.departments'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ __('admin.nav.departments') }}</h3>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.departments.create') }}">{{ __('admin.common.create') }}</a>
        </div>
        <div class="admin-panel-body">
            <div class="table-wrap"><table class="admin-table">
                <thead><tr><th>{{ __('admin.common.name_fr') }}</th><th>{{ __('admin.common.manager') }}</th><th></th><th>{{ __('admin.common.status') }}</th><th>{{ __('admin.common.actions') }}</th></tr></thead>
                <tbody>
                @forelse($departments as $department)
                    <tr>
                        <td><strong>{{ $department->name_fr }}</strong><br><span class="muted">{{ $department->name_en }}</span></td>
                        <td>{{ $department->manager_name ?? '—' }}<br><span class="muted">{{ $department->manager_title_fr }}</span></td>
                        <td>{{ $department->service_categories_count }}</td>
                        <td><span class="status status-{{ $department->is_active ? 'published' : 'draft' }}">{{ $department->is_active ? __('admin.common.active') : __('admin.common.inactive') }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-light btn-sm" href="{{ route('admin.departments.edit', $department) }}">{{ __('admin.common.edit') }}</a>
                                <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" data-confirm="{{ __('admin.common.confirm_delete') }}">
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
            <div class="mt-2">{{ $departments->links('public.partials.pagination') }}</div>
        </div>
    </div>
@endsection
