@extends('appshell::layouts.public')

@section('title'){{ __('Just joined :appname', ['appname' => $appname]) }}@stop

@section('content')
    <x-appshell::auth-panel :title="__('Welcome to :appname', ['appname' => $appname])"
                            :subtitle="__('Congrats :name, you have successfully joined :appname.', ['name' => $user->name, 'appname' => $appname])">

        <a href="{{ route($appshell->routes['login']) }}" class="btn btn-primary auth-submit">{{ __('Go to login') }}</a>

    </x-appshell::auth-panel>
@endsection
