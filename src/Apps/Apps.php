<?php

declare(strict_types=1);

/**
 * Contains the Apps class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Apps;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Konekt\AppShell\Icons\AppShellIcons;
use Konekt\Menu\Facades\Menu;
use Konekt\Menu\Item;

/**
 * Derives the apps from the AppShell menu, and resolves which one is active.
 * Available in views as `helper('apps')`.
 *
 * Root menu items without children (or the ones opted-out with `data('app', false)`)
 * are collected into an implicit default app, so that existing menus keep working.
 *
 * The active app is (in order of precedence):
 *  1. the one explicitly activated for the current request, @see self::activate()
 *  2. the one containing the active menu item
 *  3. the last active app of the user (stored in the session)
 *  4. the first available primary app
 */
final class Apps
{
    public const DEFAULT_APP = 'default_app';

    private const REQUEST_ATTRIBUTE = 'appshell.active_app';
    private const SESSION_KEY = 'appshell.last_app';

    public function __construct(
        private readonly string $menuName = 'appshell',
    ) {
    }

    /**
     * Returns every app in menu order, regardless whether the current user can access them
     *
     * @return Collection<string, App>
     */
    public function all(): Collection
    {
        if (null === $menu = Menu::get($this->menuName)) {
            return collect();
        }

        $result = [];
        $orphans = [];
        foreach ($menu->items->roots() as $item) {
            /** @var Item $item */
            if (App::isApp($item)) {
                $result[$item->name] = App::fromMenuItem($item);
                continue;
            }

            if (empty($orphans)) {
                // The default app takes the position of its first item
                $result[self::DEFAULT_APP] = null;
            }
            $orphans[] = $item;
        }

        if (!empty($orphans)) {
            $result[self::DEFAULT_APP] = $this->makeDefaultApp(collect($orphans));
        }

        return collect($result);
    }

    /**
     * Returns the apps the current user can access
     *
     * @return Collection<string, App>
     */
    public function available(): Collection
    {
        return $this->all()->filter(fn (App $app) => $app->isAllowed());
    }

    /** @return Collection<string, App> */
    public function primary(): Collection
    {
        return $this->available()->filter(fn (App $app) => AppPlacement::Primary === $app->placement);
    }

    /** @return Collection<string, App> */
    public function secondary(): Collection
    {
        return $this->available()->filter(fn (App $app) => AppPlacement::Secondary === $app->placement);
    }

    public function get(string $name): ?App
    {
        return $this->all()->get($name);
    }

    /**
     * Explicitly sets the active app for the current request. Useful for
     * pages that aren't linked from the menu. Can be called from a
     * controller or a view, eg.: `@php(helper('apps')->activate('stift'))`
     */
    public function activate(string $name): void
    {
        $this->request()?->attributes->set(self::REQUEST_ATTRIBUTE, $name);
    }

    public function active(): ?App
    {
        $apps = $this->available();
        if ($apps->isEmpty()) {
            return null;
        }

        $request = $this->request();
        $explicit = $request?->attributes->get(self::REQUEST_ATTRIBUTE);
        if (is_string($explicit) && $apps->has($explicit)) {
            return $this->remember($apps->get($explicit));
        }

        if (null !== $app = $apps->first(fn (App $app) => $app->containsActiveItem())) {
            return $this->remember($app);
        }

        $last = $request?->hasSession() ? $request->session()->get(self::SESSION_KEY) : null;
        if (is_string($last) && $apps->has($last)) {
            return $apps->get($last);
        }

        return $apps->first(fn (App $app) => AppPlacement::Primary === $app->placement) ?? $apps->first();
    }

    public function isActive(App|string $app): bool
    {
        $name = $app instanceof App ? $app->name : $app;

        return $name === $this->active()?->name;
    }

    private function makeDefaultApp(Collection $items): App
    {
        return new App(
            name: self::DEFAULT_APP,
            title: config('konekt.app_shell.ui.default_app.title') ?? __('General'),
            icon: config('konekt.app_shell.ui.default_app.icon') ?? AppShellIcons::MORE_ITEMS,
            placement: AppPlacement::Primary,
            items: $items,
        );
    }

    private function remember(App $app): App
    {
        $request = $this->request();
        if ($request?->hasSession() && $request->session()->get(self::SESSION_KEY) !== $app->name) {
            $request->session()->put(self::SESSION_KEY, $app->name);
        }

        return $app;
    }

    private function request(): ?Request
    {
        return app()->bound('request') ? app('request') : null;
    }
}
