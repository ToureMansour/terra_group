@extends('layouts.auth')

@section('title', __('admin.auth.login_title'))

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <img src="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" alt="TERRA Group">
            <h1>{{ __('admin.auth.login_title') }}</h1>
            <p class="subtitle">{{ __('admin.auth.login_subtitle') }}</p>

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.attempt') }}">
                @csrf
                <div class="field mb-2">
                    <label for="email">{{ __('admin.auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                </div>
                <div class="field mb-2">
                    <label for="password">{{ __('admin.auth.password') }}</label>
                    <x-password-input id="password" name="password" />
                </div>
                <label class="check-field mb-2">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    <span>{{ __('admin.auth.remember') }}</span>
                </label>
                <button class="btn btn-primary" type="submit" style="width:100%">{{ __('admin.auth.login') }}</button>
            </form>
            <p class="text-center mt-2"><a href="{{ route('admin.password.request') }}">{{ __('admin.auth.forgot') }}</a></p>
        </div>
    </div>
@endsection
