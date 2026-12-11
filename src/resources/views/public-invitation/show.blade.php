@extends('appshell::layouts.public')

@section('title'){{ __('Invitation to join :appname', ['appname' => $appname]) }}@stop

@section('content')
    @if($invitation->isStillValid())
        <x-appshell::auth-panel :title="__('Join :appname', ['appname' => $appname])"
                                :subtitle="__('You’ve been invited to create an account and join :appname. To proceed, enter your details below.', ['appname' => $appname])">

            @if ($errors->has('hash'))
                <x-appshell::alert variant="danger" class="auth-alert" role="alert">
                    {{ __('The invitation code you\'re trying to use is wrong! Looks like a forged one.') }}
                </x-appshell::alert>
            @endif

            <form method="POST" action="{{ route('appshell.public.invitation.accept') }}" class="auth-form">
                @csrf
                <input type="hidden" name="hash" value="{{ $invitation->hash }}" />

                <x-appshell::auth-field name="name" :label="__('Name')" :value="old('name', $invitation->name)"
                                        :placeholder="__('Your name (eg. John Smith)')" autocomplete="name" required autofocus />

                <x-appshell::auth-field name="email" type="email" :label="__('Email')" :value="$invitation->email" disabled />

                <div style="display: none">
                    {{-- This block is to trick browser's autocompletion detection which is extremely pushy --}}
                    <?php $fakeElementId = 'ooh' . uniqid(); ?>
                    <input type="text" name="{{ $fakeElementId }}" id="{{ $fakeElementId }}" value="{{ uniqid() }}" />
                </div>

                <x-appshell::auth-field name="password" type="password" :label="__('Password')" autocomplete="new-password" required />

                <x-appshell::auth-field name="password_confirmation" id="password-confirm" type="password" :label="__('Confirm password')"
                                        autocomplete="new-password" required />

                <button type="submit" class="btn btn-primary auth-submit">{{ __('Create account and join') }}</button>
            </form>

        </x-appshell::auth-panel>
    @else
        <x-appshell::auth-panel :title="__('Join :appname', ['appname' => $appname])">
            <div class="auth-alert">
                @include('appshell::public-invitation._invalid')
            </div>

            <a href="{{ route($appshell->routes['login']) }}" class="btn btn-primary auth-submit">{{ __('Go to login') }}</a>
        </x-appshell::auth-panel>
    @endif
@endsection

@push('footer-scripts')
    @if($invitation->isStillValid())
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                document.getElementById('{{ $fakeElementId }}').remove();
            }, 470);
        });
    </script>
    @endif
@endpush
