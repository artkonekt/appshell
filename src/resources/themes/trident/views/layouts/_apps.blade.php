<nav id="sidebar-apps">
    <nav class="sidebar-apps-primary">
        <a href="{{ $appshell->url }}"><img src="{{ $appshell->logoUri ?: '/img/trident.svg' }}" class="logo" alt="{{ $appshell->name }}" title="{{ $appshell->name }} Home" /></a>
        <a href="#" class="app-selected" title="App"><i class="fa-light fa-people-group"></i></a>
{{--        @foreach($appshellMenu->items->roots() as $app)--}}
{{--            @unless('settings_group' === $app->name)--}}
{{--            <a href="#" title="{{ $app->title }}">--}}
{{--                <i class="fa-light fa-{{ $app->data('icon') ?? 'arrow-left' }}"></i>--}}
{{--            </a>--}}
{{--            @endunless--}}
{{--        @endforeach--}}
    </nav>

    <nav class="sidebar-apps-secondary">
        <a href="#" title="Settings"><i class="fa-light fa-gear"></i></a>
        @auth
            <span class="sidebar-apps-item-separator"> </span>
            <div class="dropdown dropend sidebar-apps-account">
                <a href="#" class="sidebar-apps-account-toggle" data-bs-toggle="dropdown" aria-haspopup="true"
                   aria-expanded="false" id="account-dropdown-link" title="{{ Auth::user()->name }}">
                    <img src="{{ avatar_image_url(Auth::user(), 60) }}" class="avatar avatar-30" alt="{{ Auth::user()->name }}">
                </a>
                <ul class="dropdown-menu" aria-labelledby="account-dropdown-link">
                    <li><h6 class="dropdown-header">{{ Auth::user()->name }}</h6></li>
                    <li><a class="dropdown-item" href="{{ route('appshell.account.display') }}">{{ __('Account') }}</a></li>
                    <li><a class="dropdown-item" href="{{ route('appshell.preferences.index') }}">{{ __('Preferences') }}</a></li>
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
