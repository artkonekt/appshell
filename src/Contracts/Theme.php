<?php

declare(strict_types=1);
/**
 * Contains the Theme interface.
 *
 * @copyright   Copyright (c) 2019 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2019-02-24
 *
 */

namespace Konekt\AppShell\Contracts;

use Konekt\Extend\Contracts\Registerable;

interface Theme extends Registerable
{
    public const COMPONENT_NAMESPACE = 'Konekt\\AppShell\\Components';

    /** Converts a theme color to hex, using the current color scheme */
    public function themeColorToHex(?string $themeColorName): string;

    /** Converts a hex color to a theme color, using the current color scheme */
    public function hexToThemeColor(string $hexColor): ?string;

    public function layout(string $variant): string;

    public function viewNamespace(): string;

    /**
     * Returns the theme's color schemes keyed by their id. There's at least one; the first is the default, unless set otherwise.
     *
     * @return array<string, ColorScheme>
     */
    public function colorSchemes(): array;

    public function defaultColorScheme(): ColorScheme;

    /**
     * Returns the current color scheme: the one picked by withColorScheme(), or else the one in
     * the current user's preferences, or else the default. Unknown ids fall back to the default.
     */
    public function colorScheme(): ColorScheme;

    /** Returns a copy of the theme that uses the given color scheme, regardless of the user's preference */
    public function withColorScheme(string $id): static;
}
