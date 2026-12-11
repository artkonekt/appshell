@php($activeApp ??= helper('apps')->active())
<nav id="sidebar-apps">
    <nav class="sidebar-apps-primary">
        <a href="{{ $appshell->url }}" class="sidebar-apps-logo"><img src="{{ $appshell->logoUriFor($theme->colorScheme()) ?: '/img/trident.svg' }}" class="logo" width="32" height="32" data-trident-logo alt="{{ $appshell->name }}" title="{{ $appshell->name }} Home" /></a>
        @auth
            @foreach(helper('apps')->primary() as $app)
                @include('trident::layouts._app_link')
            @endforeach
        @endauth
    </nav>

    <nav class="sidebar-apps-secondary">
        @auth
            @foreach(helper('apps')->secondary() as $app)
                @include('trident::layouts._app_link')
            @endforeach
            <span class="sidebar-apps-item-separator"> </span>
            <div class="dropdown dropend sidebar-apps-account">
                <a href="#" class="sidebar-apps-account-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true"
                   aria-expanded="false" id="account-dropdown-link" title="{{ Auth::user()->name }}">
                    <img src="{{ avatar_image_url(Auth::user(), 60) }}" class="avatar avatar-30" alt="{{ Auth::user()->name }}">
                </a>
                <ul class="dropdown-menu" aria-labelledby="account-dropdown-link">
                    <li><h6 class="dropdown-header">{{ Auth::user()->name }}</h6></li>
                    <li><a class="dropdown-item" href="{{ route('appshell.account.display') }}">{{ __('Account') }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('appshell.preferences.index') }}">{{ __('Preferences') }}</a></li>
                    @if(count($theme->colorSchemes()) > 1)
                        <li><hr class="dropdown-divider"></li>
                        <li>@include('trident::layouts._color_scheme_picker')</li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route($appshell->routes['logout']) }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>
                    </li>
                </ul>
                <form id="logout-form" action="{{ route($appshell->routes['logout']) }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        @endauth
    </nav>
</nav>
