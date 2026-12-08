@extends($theme->layout('private'))

@section('title')Badges
@endsection

@section('content')
    <div class="row">
        <div class="col col-md-8">
            @foreach(['primary', 'secondary', 'info', 'success', 'warning', 'danger', 'light', 'dark'] as $variant)
                <x-appshell::badge variant="{{ $variant }}">
                    {{ $variant }}
                </x-appshell::badge>
            @endforeach
        </div>
    </div>
    <div class="row mt-3">
        <div class="col col-md-8">
            <x-appshell::badge color="#2DB37F">custom color</x-appshell::badge>
            <x-appshell::badge color="#F5E663">light custom color</x-appshell::badge>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col col-md-8">
            @foreach(['primary', 'secondary', 'info', 'success', 'warning', 'danger', 'light', 'dark'] as $variant)
                <x-appshell::badge variant="{{ $variant }}" classic="1">
                    {{ $variant }}
                </x-appshell::badge>
            @endforeach
            <x-appshell::badge color="#2DB37F" classic="1">custom color</x-appshell::badge>
            <x-appshell::badge color="#F5E663" classic="1">light custom color</x-appshell::badge>
        </div>
    </div>
@endsection
