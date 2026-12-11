@extends('appshell::layouts.public')

@section('title'){{ __('Reset Password') }}@stop

@section('content')
    <x-appshell::auth-panel :title="__('Forgot your password?')"
                            :subtitle="__('Enter your email and we’ll send you a link to reset your password')">

        @if (session('status'))
            <x-appshell::alert variant="success" class="auth-alert" role="status">{{ session('status') }}</x-appshell::alert>
        @endif

        <form method="POST" action="{{ route($appshell->routes['password.email']) }}" class="auth-form">
            @csrf

            <x-appshell::auth-field name="email" type="email" :label="__('Email')" :value="old('email')"
                                    placeholder="m@example.com" autocomplete="username" required autofocus />

            <button type="submit" class="btn btn-primary auth-submit">{{ __('Send password reset link') }}</button>
        </form>

        <p class="auth-footer">
            {{ __('Remembered it?') }} <a href="{{ route($appshell->routes['login']) }}" class="auth-link">{{ __('Back to login') }}</a>
        </p>

    </x-appshell::auth-panel>
@endsection
