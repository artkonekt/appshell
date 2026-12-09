<?php

declare(strict_types=1);

/**
 * Contains the ThemeComposer class.
 *
 * @copyright   Copyright (c) 2020 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2020-03-22
 *
 */

namespace Konekt\AppShell\ViewComposers;

use Konekt\AppShell\Contracts\Theme;

class ThemeComposer
{
    public static ?Theme $forcedTheme = null;

    private ?Theme $theme = null;

    public function compose($view)
    {
        $view->with('theme', $this->theme());
    }

    /**
     * A lightweight alternative to registering the class itself as a composer:
     * Laravel would instantiate a new composer object via the container for
     * every single view, which adds up when rendering widget-heavy pages.
     */
    public static function composeView($view): void
    {
        $view->with('theme', self::$forcedTheme ?? app('appshell.theme'));
    }

    public static function enforceTheme(Theme $theme)
    {
        self::$forcedTheme = $theme;
    }

    private function theme(): Theme
    {
        if (null === $this->theme) {
            $this->theme = self::$forcedTheme ?? app('appshell.theme');
        }

        return $this->theme;
    }
}
