@extends('layouts.auth')

@section('title', __('admin.auth.reset_title'))

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <img src="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" alt="TERRA Group">
            <h1>{{ __('admin.auth.reset_title') }}</h1>
            <p class="subtitle">{{ __('admin.auth.reset_subtitle') }}</p>

            @if($errors->any())
                <div class="alert alert-error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            @endif

            <form method="POST" action="{{ route('admin.password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="field mb-2">
                    <label for="email">{{ __('admin.auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autofocus>
                </div>
                <div class="field mb-2">
                    <label for="password">{{ __('admin.auth.new_password') }}</label>
                    <x-password-input id="password" name="password" autocomplete="new-password" />
                </div>
                <div class="field mb-2">
                    <label for="password_confirmation">{{ __('admin.auth.confirm_password') }}</label>
                    <x-password-input id="password_confirmation" name="password_confirmation" autocomplete="new-password" />
                </div>
                <button class="btn btn-primary" type="submit" style="width:100%">{{ __('admin.auth.reset') }}</button>
            </form>
        </div>
    </div>
@endsection
