<a href="{{ $app->url() }}" title="{{ $app->title }}" data-app="{{ $app->name }}" aria-controls="sidebar-menu-panel-{{ $app->name }}"
   @class(['app-selected' => $app->name === $activeApp?->name, 'app-active' => $app->name === $activeApp?->name])>
    {!! icon($app->icon ?? 'more-items') !!}
</a>
