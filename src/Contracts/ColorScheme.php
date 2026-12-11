<?php

declare(strict_types=1);

/**
 * Contains the ColorScheme interface.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Contracts;

/**
 * A set of colors for a theme. The theme's components and layouts are the same
 * in each of its color schemes, only the colors differ.
 */
interface ColorScheme
{
    public function id(): string;

    public function name(): string;

    /** Whether the color scheme's chrome (eg. the sidebar, the apps bar) is dark, so that it needs a logo made for dark backgrounds */
    public function hasDarkChrome(): bool;

    /**
     * The two hex colors that represent the color scheme in a color scheme picker (eg. its chrome and its accent color)
     *
     * @return array{0: string, 1: string}
     */
    public function swatch(): array;

    /** Returns the hex value of a theme color (see the ThemeColor enum) in this color scheme */
    public function themeColorToHex(?string $themeColorName): string;

    /** Returns the theme color (see the ThemeColor enum) of a hex value, or null if it's none of this color scheme's theme colors */
    public function hexToThemeColor(string $hexColor): ?string;
}
