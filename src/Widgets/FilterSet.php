<?php

declare(strict_types=1);

/**
 * Contains the FilterSet class.
 *
 * @copyright   Copyright (c) 2021 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2021-04-18
 *
 */

namespace Konekt\AppShell\Widgets;

use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Konekt\AppShell\Contracts\Filter as FilterContract;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Contracts\Widget;
use Konekt\AppShell\Filters\Filters;
use Konekt\AppShell\Traits\RendersThemedWidget;
use Konekt\AppShell\Widgets;
use Konekt\AppShell\Widgets\Concerns\HasParent;
use Konekt\AppShell\Widgets\FilterBar\FilterBarLayout;

class FilterSet implements Widget
{
    use HasParent;
    use RendersThemedWidget;

    /** The default name of the view fragment that gets reloaded when the filters change (see useAsyncLoader()) */
    public const string DEFAULT_ASYNC_FRAGMENT = 'filtered-list';

    /** The request header carrying the name of the fragment the async loader asks for */
    public const string ASYNC_REQUEST_HEADER = 'X-AppShell-Filtered-List';

    protected Filters $filters;

    protected ?string $asyncFragment = null;

    protected array $widgets = [];

    protected string $route;

    private ?FilterBarLayout $layout = null;

    public function __construct(Theme $theme, string $route, Filters $filters)
    {
        $this->theme = $theme;
        $this->filters = $filters;
        $this->route = $route;

        /** @var FilterContract $filter */
        foreach ($filters as $filter) {
            $options = [
                'id' => $filter->id(),
                'type' => $filter->widgetType(),
                'title' => $filter->label(),
                'placeholder' => $filter->placeholder(),
                'searchable' => $filter->searchable(),
                'options' => $filter->possibleValues(),
                'isActive' => $filters->isActive($filter->id()),
                'criteria' => $filters->activeOne($filter->id()) ? $filters->activeOne($filter->id())->criteria() : null,
            ];

            $this->widgets[] = Widgets::make(AppShellWidgets::FILTER, $options, $theme);
        }
    }

    public static function create(Theme $theme, array $options = []): Widget
    {
        return new static(
            $theme,
            $options['route'] ?? Route::currentRouteName(), // @todo make this work without named routes and current route
            $options['filters'] ?? Filters::make([])
        );
    }

    public function render($data = null): string
    {
        return $this->renderViewFromTheme('filterset', [
            'widgets' => $this->widgets,
            'filters' => $this->filters,
            'route' => $this->route,
            'filterset' => $this,
        ]);
    }

    /** The filter bar layout, used by themes that display the filters on a bar (eg. Trident) */
    public function layout(): FilterBarLayout
    {
        return $this->layout ??= new FilterBarLayout($this->filters, $this->baseUrl(), Request::query());
    }

    /** The URL the filters get applied to: the current one if we're on the route, so that route params are kept */
    protected function baseUrl(): string
    {
        if ('' === $this->route || Route::currentRouteName() === $this->route || !Route::has($this->route)) {
            return URL::current();
        }

        return route($this->route);
    }

    public function filters(): Filters
    {
        return $this->filters;
    }

    /**
     * Changing the filters reloads only the given fragment of the view, instead of the entire page.
     * The view has to define the fragment (eg. with the filtered-list component), and the controller
     * has to respond with it (see the RespondsWithFilteredList trait). Supported by the Trident theme.
     */
    public function useAsyncLoader(string $fragment = self::DEFAULT_ASYNC_FRAGMENT): static
    {
        $this->asyncFragment = $fragment;

        return $this;
    }

    public function usesAsyncLoader(): bool
    {
        return null !== $this->asyncFragment;
    }

    public function asyncFragment(): ?string
    {
        return $this->asyncFragment;
    }
}
