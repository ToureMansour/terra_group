@extends('layouts.admin')

@section('title', __('admin.nav.members'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ __('admin.nav.members') }}</h3>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.members.create') }}">{{ __('admin.common.create') }}</a>
        </div>
        <div class="admin-panel-body">
            <div class="table-wrap"><table class="admin-table">
                <thead><tr><th>{{ __('admin.common.name') }}</th><th>{{ __('admin.common.role') }}</th><th>{{ __('admin.common.department') }}</th><th></th><th>{{ __('admin.common.status') }}</th><th>{{ __('admin.common.actions') }}</th></tr></thead>
                <tbody>
                @forelse($members as $member)
                    <tr>
                        <td><strong>{{ $member->name ?: '—' }}</strong></td>
                        <td>{{ $member->role_fr }}<br><span class="muted">{{ $member->role_en }}</span></td>
                        <td>{{ $member->department?->name_fr ?? '—' }}</td>
                        <td>{{ $member->sort_order }}</td>
                        <td><span class="status status-{{ $member->is_active ? 'published' : 'draft' }}">{{ $member->is_active ? __('admin.common.active') : __('admin.common.inactive') }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-light btn-sm" href="{{ route('admin.members.edit', $member) }}">{{ __('admin.common.edit') }}</a>
                                <form method="POST" action="{{ route('admin.members.destroy', $member) }}" data-confirm="{{ __('admin.common.confirm_delete') }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">{{ __('admin.common.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">{{ __('site.common.no_results') }}</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="mt-2">{{ $members->links('public.partials.pagination') }}</div>
        </div>
    </div>
@endsection
