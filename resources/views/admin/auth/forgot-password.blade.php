@extends('layouts.auth')

@section('title', __('admin.auth.forgot'))

@section('content')
    <div class="auth-wrap">
        <div class="auth-card">
            <img src="{{ image_url(setting('logo_image'), '/images/logo.jpeg') }}" alt="TERRA Group">
            <h1>{{ __('admin.auth.forgot') }}</h1>
            <p class="subtitle">{{ __('admin.auth.reset_subtitle') }}</p>

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
            @endif

            <form method="POST" action="{{ route('admin.password.email') }}">
                @csrf
                <div class="field mb-2">
                    <label for="email">{{ __('admin.auth.email') }}</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                </div>
                <button class="btn btn-primary" type="submit" style="width:100%">{{ __('admin.auth.send_reset') }}</button>
            </form>
            <p class="text-center mt-2"><a href="{{ route('admin.login') }}">{{ __('admin.auth.login') }}</a></p>
        </div>
    </div>
@endsection
