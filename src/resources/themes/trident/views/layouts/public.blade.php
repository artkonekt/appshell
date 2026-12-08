<!DOCTYPE html>
<html lang="{{ config('app.locale') }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') &middot; {{ $appshell->name }}</title>

    <!-- Styles -->
    <link href="{{ encore('/build/trident.css') }}" media="all" type="text/css" rel="stylesheet" />
{{--    <link href="{{ $appshell->useMix ? mix('/build/trident.css') : asset('/build/trident.css') }}" media="all" type="text/css" rel="stylesheet" />--}}

    <link rel="stylesheet" href="https://use.typekit.net/utx1hrc.css">
    <script src="https://kit.fontawesome.com/f2a94220aa.js" crossorigin="anonymous"></script>

    {!! icon_theme_assets() !!}
    @include('appshell::layouts.default._header_includes', ['appshellLayout' => 'public'])

    <!-- Scripts -->
    <script>
        window.Laravel = {!! json_encode([
            'csrfToken' => csrf_token(),
        ]) !!};
    </script>
    @stack('header-scripts')
</head>
<body class="appshell-public-layout">

    <main id="appshell-public-main">
        <header class="public-brand">
            <img src="{{ $appshell->logoUri ?: '/img/trident.svg' }}" class="public-brand-logo" alt="{{ $appshell->name }}" />
            <h1 class="public-brand-name">{{ $appshell->name }}</h1>
        </header>

        <section class="public-content">
            @yield('content')
        </section>
    </main>

    {{--    <script src="{{ $appshell->useMix ? mix('/build/trident.js') : asset('/build/trident.js') }}"></script>--}}
    <script src="{{ encore('/build/trident.js') }}"></script>

    @include('trident::layouts._flash')

@stack('footer-scripts')
@include('appshell::layouts.default._footer_includes', ['appshellLayout' => 'public'])
@yield('scripts')
@stack('bottom')
</body>
</html>
