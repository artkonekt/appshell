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
        <span class="sidebar-apps-item-separator"> </span>
        <a href="#"><img src="https://www.gravatar.com/avatar/dd0c7094dfe8ec286241d0fba329e083.jpg?s=100&d=retro" class="avatar avatar-30"></a>
    </nav>
</nav>
