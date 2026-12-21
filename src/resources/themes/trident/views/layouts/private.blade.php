<!DOCTYPE html>
<html lang="{{ config('app.locale') }}" data-trident-scheme="{{ $theme->colorScheme()->id() }}">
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

    {!! icon_theme_assets() !!}
    @include('appshell::layouts.default._header_includes', ['appshellLayout' => 'private'])

    <!-- Scripts -->
    <script>
        window.Laravel = {!! json_encode([
            'csrfToken' => csrf_token(),
        ]) !!};
    </script>
    @stack('header-scripts')
</head>
@php($sidebarCollapsed = Auth::check() && preference(\Konekt\AppShell\Preferences\SidebarCollapsedPreference::KEY))
<body @class(['appshell-layout', 'sidebar-collapsed' => $sidebarCollapsed])>
    @php($activeApp = Auth::guest() ? null : helper('apps')->active())

    @include('trident::layouts._apps')

    <div id="appshell-body">
        @include('trident::layouts._topbar')

        <div id="appshell-workarea">
            @include('trident::layouts._sidemenu')

            <main id="appshell-main">
                @include('trident::layouts._header')
                <section class="content">
                    <div class="content-workspace">
                        @yield('content')
                    </div>
                </section>
            </main>
        </div>
    </div>

    <div class="sidebar-backdrop" data-trident-dismiss="sidebar"></div>

{{--    <script src="{{ $appshell->useMix ? mix('/build/trident.js') : asset('/build/trident.js') }}"></script>--}}
    <script src="{{ encore('/build/trident.js') }}"></script>

    @include('trident::layouts._flash')

@stack('footer-scripts')
@include('appshell::layouts.default._footer_includes', ['appshellLayout' => 'private'])
@yield('scripts')
@stack('bottom')
</body>
</html>
