@extends('layouts.admin')

@section('title', __('admin.dashboard.title'))

@section('content')
    <p class="muted mb-3">{{ __('admin.dashboard.welcome') }}</p>

    <div class="stat-grid">
        <div class="stat-card"><span>{{ __('admin.dashboard.services') }}</span><strong>{{ $stats['services'] }}</strong></div>
        <div class="stat-card"><span>{{ __('admin.dashboard.trainings') }}</span><strong>{{ $stats['trainings'] }}</strong></div>
        <div class="stat-card"><span>{{ __('admin.dashboard.projects') }}</span><strong>{{ $stats['projects'] }}</strong></div>
        <div class="stat-card"><span>{{ __('admin.dashboard.posts') }}</span><strong>{{ $stats['posts'] }}</strong></div>
        <div class="stat-card"><span>{{ __('admin.dashboard.messages') }}</span><strong>{{ $stats['messages'] }}</strong></div>
        <div class="stat-card"><span>{{ __('admin.dashboard.unread_messages') }}</span><strong>{{ $stats['unread_messages'] }}</strong></div>
    </div>

    <div class="grid-2">
        <div class="admin-panel">
            <div class="admin-panel-head">
                <h3>{{ __('admin.dashboard.latest_messages') }}</h3>
                <a class="btn btn-light btn-sm" href="{{ route('admin.messages.index') }}">{{ __('admin.dashboard.view') }}</a>
            </div>
            <div class="admin-panel-body">
                @if($latestMessages->isEmpty())
                    <p class="muted">{{ __('admin.dashboard.no_messages') }}</p>
                @else
                    <div class="table-wrap"><table class="admin-table">
                        <thead><tr><th>{{ __('admin.auth.email') }}</th><th>{{ __('site.contact.subject') }}</th><th>{{ __('admin.common.status') }}</th></tr></thead>
                        <tbody>
                        @foreach($latestMessages as $message)
                            <tr>
                                <td>{{ $message->name }}<br><span class="muted">{{ $message->email }}</span></td>
                                <td>{{ $message->subject }}</td>
                                <td><span class="status status-{{ $message->status }}">{{ __('admin.common.'.$message->status) }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                @endif
            </div>
        </div>

        <div class="admin-panel">
            <div class="admin-panel-head">
                <h3>{{ __('admin.dashboard.latest_posts') }}</h3>
                <a class="btn btn-light btn-sm" href="{{ route('admin.news.index') }}">{{ __('admin.dashboard.view') }}</a>
            </div>
            <div class="admin-panel-body">
                @if($latestPosts->isEmpty())
                    <p class="muted">{{ __('admin.dashboard.no_posts') }}</p>
                @else
                    <div class="table-wrap"><table class="admin-table">
                        <thead><tr><th>{{ __('admin.common.title_fr') }}</th><th>{{ __('admin.common.status') }}</th></tr></thead>
                        <tbody>
                        @foreach($latestPosts as $post)
                            <tr>
                                <td>{{ $post->title_fr }}</td>
                                <td><span class="status status-{{ $post->status }}">{{ $post->status === 'published' ? __('admin.common.published') : __('admin.common.draft') }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                @endif
            </div>
        </div>
    </div>
@endsection
