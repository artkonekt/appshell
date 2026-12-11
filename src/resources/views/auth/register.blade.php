@extends('appshell::layouts.public')

@section('title'){{ __('Register') }}@stop

@section('content')
    <x-appshell::auth-panel :title="__('Create an account')"
                            :subtitle="__('Sign up to :appname with your email and a password', ['appname' => $appshell->name])">

        <form method="POST" action="{{ route($appshell->routes['register']) }}" class="auth-form">
            @csrf

            <x-appshell::auth-field name="name" :label="__('Name')" :value="old('name')"
                                    autocomplete="name" required autofocus />

            <x-appshell::auth-field name="email" type="email" :label="__('Email')" :value="old('email')"
                                    placeholder="m@example.com" autocomplete="username" required />

            <x-appshell::auth-field name="password" type="password" :label="__('Password')"
                                    autocomplete="new-password" required />

            <x-appshell::auth-field name="password_confirmation" id="password-confirm" type="password" :label="__('Confirm password')"
                                    autocomplete="new-password" required />

            <button type="submit" class="btn btn-primary auth-submit">{{ __('Register') }}</button>
        </form>

        <p class="auth-footer">
            {{ __('Already have an account?') }} <a href="{{ route($appshell->routes['login']) }}" class="auth-link">{{ __('Log in') }}</a>
        </p>

    </x-appshell::auth-panel>
@endsection
