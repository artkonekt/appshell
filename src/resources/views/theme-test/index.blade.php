@extends('appshell::theme-test.layout')

@section('content')
    <h1>AppShell Theme Tester</h1>
    <h2>Pick a Theme</h2>
    @foreach($themes as $id => $theme)
        <div style="margin: 1rem; padding: 1rem; background-color: #b2b2b2; border-radius: .5rem">
            <h2 style="margin: 0 0 1em;">{{ $theme->getName() }}</h2>
            @foreach($theme->colorSchemes() as $schemeId => $scheme)
                <div style="margin: .5rem 0">
                    <a style="display: inline-block; min-width: 8rem; color: {{ $scheme->themeColorToHex('primary') }};" href="{{ route('appshell.dev.theme.page', [$id, 'dashboard', 'scheme' => $schemeId]) }}">{{ $scheme->name() }}</a>
                    @foreach($colors as $colorId => $label)
                        <span style="height: 1.25rem; width: 1.2rem; display: inline-block; margin-right: .5rem; vertical-align: middle; background-color: {{ $scheme->themeColorToHex($colorId) }}"
                              title="{{ $label }}"
                        ></span>
                    @endforeach
                </div>
            @endforeach
        </div>
    @endforeach
@endsection
