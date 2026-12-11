<?php

declare(strict_types=1);

/**
 * Contains the ColorSchemePreference class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Preferences;

use Konekt\AppShell\Contracts\ColorScheme;
use Konekt\Gears\Contracts\Preference;

/**
 * The color scheme the user has picked from the active theme's color schemes.
 * The theme falls back to its default color scheme if it has no color scheme with the picked id.
 */
class ColorSchemePreference implements Preference
{
    public const KEY = 'appshell.ui.color_scheme';

    public function key()
    {
        return self::KEY;
    }

    public function default()
    {
        return theme()->defaultColorScheme()->id();
    }

    public function isAllowed()
    {
        return true;
    }

    public function options()
    {
        return array_map(fn (ColorScheme $colorScheme) => $colorScheme->name(), theme()->colorSchemes());
    }
}
