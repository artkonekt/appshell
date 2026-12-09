<a href="{{ $app->url() }}" title="{{ $app->title }}" @class(['app-selected' => $app->name === $activeApp?->name])>
    {!! icon($app->icon ?? 'more-items') !!}
</a>
