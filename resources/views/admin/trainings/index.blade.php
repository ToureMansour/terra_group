@extends('layouts.admin')

@section('title', __('admin.nav.trainings'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ __('admin.nav.trainings') }}</h3>
            <a class="btn btn-primary btn-sm" href="{{ route('admin.trainings.create') }}">{{ __('admin.common.create') }}</a>
        </div>
        <div class="admin-panel-body">
            <div class="table-wrap"><table class="admin-table">
                <thead><tr><th>{{ __('admin.common.title_fr') }}</th><th>{{ __('site.common.department') }}</th><th>{{ __('admin.common.status') }}</th><th>{{ __('admin.common.actions') }}</th></tr></thead>
                <tbody>
                @forelse($trainings as $training)
                    <tr>
                        <td><strong>{{ $training->title_fr }}</strong><br><span class="muted">{{ $training->title_en }}</span></td>
                        <td>{{ $training->department?->localized('name') }}</td>
                        <td><span class="status status-{{ $training->is_published ? 'published' : 'draft' }}">{{ $training->is_published ? __('admin.common.published') : __('admin.common.draft') }}</span></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-light btn-sm" href="{{ route('admin.trainings.edit', $training) }}">{{ __('admin.common.edit') }}</a>
                                <form method="POST" action="{{ route('admin.trainings.destroy', $training) }}" data-confirm="{{ __('admin.common.confirm_delete') }}">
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
            <div class="mt-2">{{ $trainings->links('public.partials.pagination') }}</div>
        </div>
    </div>
@endsection
