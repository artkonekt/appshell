@extends('appshell::layouts.public')

@section('title'){{ __('Login') }}@stop

@section('content')
    <x-appshell::auth-panel :title="__('Welcome to :appname', ['appname' => $appshell->name])"
                            :subtitle="__('Log in with your email and password')">

        <form method="POST" action="{{ route($appshell->routes['login']) }}" class="auth-form">
            @csrf

            <x-appshell::auth-field name="email" type="email" :label="__('Email')" :value="old('email')"
                                    placeholder="m@example.com" autocomplete="username" required autofocus />

            <x-appshell::auth-field name="password" type="password" :label="__('Password')"
                                    autocomplete="current-password" required>
                <x-slot:aside>
                    <a href="{{ route($appshell->routes['password.request']) }}" class="auth-link">{{ __('Forgot your password?') }}</a>
                </x-slot:aside>
            </x-appshell::auth-field>

            <label class="auth-remember">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                {{ __('Remember me') }}
            </label>

            <button type="submit" class="btn btn-primary auth-submit">{{ __('Login') }}</button>
        </form>

    </x-appshell::auth-panel>
@endsection
