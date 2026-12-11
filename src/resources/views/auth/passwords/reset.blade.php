@extends('appshell::layouts.public')

@section('title'){{ __('Reset Password') }}@stop

@section('content')
    <x-appshell::auth-panel :title="__('Reset your password')" :subtitle="__('Choose a new password for your account')">

        {{-- With the Laravel UI routes, it's the same URL as the `password.update` route (POST /password/reset) --}}
        <form method="POST" action="{{ route($appshell->routes['password.request']) }}" class="auth-form">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <x-appshell::auth-field name="email" type="email" :label="__('Email')" :value="$email ?? old('email')"
                                    autocomplete="username" required />

            <x-appshell::auth-field name="password" type="password" :label="__('New password')"
                                    autocomplete="new-password" required autofocus />

            <x-appshell::auth-field name="password_confirmation" id="password-confirm" type="password" :label="__('Confirm password')"
                                    autocomplete="new-password" required />

            <button type="submit" class="btn btn-primary auth-submit">{{ __('Reset password') }}</button>
        </form>

        <p class="auth-footer">
            <a href="{{ route($appshell->routes['login']) }}" class="auth-link">{{ __('Back to login') }}</a>
        </p>

    </x-appshell::auth-panel>
@endsection
