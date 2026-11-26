@extends('layouts.admin')

@section('title', __('admin.nav.messages').' — '.$message->name)

@section('content')
    <div class="admin-panel">
        <div class="admin-panel-head">
            <h3>{{ $message->subject }}</h3>
            <a class="btn btn-light btn-sm" href="{{ route('admin.messages.index') }}">{{ __('admin.common.back') }}</a>
        </div>
        <div class="admin-panel-body">
            <div class="message-detail">
                <p><strong>{{ __('site.contact.name') }} :</strong> {{ $message->name }}</p>
                <p><strong>{{ __('site.contact.email') }} :</strong> <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></p>
                @if($message->phone)<p><strong>{{ __('site.contact.phone') }} :</strong> {{ $message->phone }}</p>@endif
                <p><strong>{{ __('site.contact.department') }} :</strong> {{ $message->department?->localized('name') ?? __('site.contact.no_department') }}</p>
                <p><strong>{{ __('site.contact.message') }} :</strong></p>
                <p>{!! nl2br(e($message->message)) !!}</p>
                <p class="muted">{{ $message->created_at?->format('d/m/Y H:i') }} — IP : {{ $message->ip_address ?? '—' }}</p>
            </div>

            <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="form-grid mt-2">
                @csrf @method('PUT')
                <div class="field">
                    <label>{{ __('admin.common.status') }}</label>
                    <select name="status">
                        <option value="new" @selected($message->status === 'new')>{{ __('admin.common.new') }}</option>
                        <option value="read" @selected($message->status === 'read')>{{ __('admin.common.read') }}</option>
                        <option value="processed" @selected($message->status === 'processed')>{{ __('admin.common.processed') }}</option>
                    </select>
                </div>
                <div class="actions">
                    <button class="btn btn-primary" type="submit">{{ __('admin.common.save') }}</button>
                    <button class="btn btn-danger" type="submit" form="delete-message" onclick="return confirm('{{ __('admin.common.confirm_delete') }}')">{{ __('admin.common.delete') }}</button>
                </div>
            </form>
            <form id="delete-message" method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="d-none">
                @csrf @method('DELETE')
            </form>
        </div>
    </div>
@endsection
