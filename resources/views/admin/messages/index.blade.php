@extends('layouts.admin')

@section('title', __('admin.nav.messages'))

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ __('admin.nav.messages') }}</h3>
            <div class="filter-bar" style="margin:0">
                <a href="{{ route('admin.messages.index') }}" class="{{ ! $status ? 'active' : '' }}">{{ __('admin.common.all') }}</a>
                <a href="{{ route('admin.messages.index', ['status' => 'new']) }}" class="{{ $status === 'new' ? 'active' : '' }}">{{ __('admin.common.new') }}</a>
                <a href="{{ route('admin.messages.index', ['status' => 'read']) }}" class="{{ $status === 'read' ? 'active' : '' }}">{{ __('admin.common.read') }}</a>
                <a href="{{ route('admin.messages.index', ['status' => 'processed']) }}" class="{{ $status === 'processed' ? 'active' : '' }}">{{ __('admin.common.processed') }}</a>
            </div>
        </div>
        <div class="admin-panel-body">
            <div class="table-wrap"><table class="admin-table">
                <thead><tr><th>{{ __('admin.auth.email') }}</th><th>{{ __('site.contact.subject') }}</th><th>{{ __('site.common.department') }}</th><th>{{ __('admin.common.status') }}</th><th>{{ __('admin.common.actions') }}</th></tr></thead>
                <tbody>
                @forelse($messages as $message)
                    <tr>
                        <td><strong>{{ $message->name }}</strong><br><span class="muted">{{ $message->email }}</span></td>
                        <td>{{ $message->subject }}</td>
                        <td>{{ $message->department?->localized('name') ?? '—' }}</td>
                        <td><span class="status status-{{ $message->status }}">{{ __('admin.common.'.$message->status) }}</span></td>
                        <td><a class="btn btn-light btn-sm" href="{{ route('admin.messages.show', $message) }}">{{ __('admin.dashboard.view') }}</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">{{ __('site.common.no_results') }}</td></tr>
                @endforelse
                </tbody>
            </table></div>
            <div class="mt-2">{{ $messages->links('public.partials.pagination') }}</div>
        </div>
    </div>
@endsection
