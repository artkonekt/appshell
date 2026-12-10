<?php

declare(strict_types=1);

/**
 * Contains the ColorScheme class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Theme;

use Konekt\AppShell\Contracts\ColorScheme as ColorSchemeContract;

final class ColorScheme implements ColorSchemeContract
{
    /** The key of the color that is used when no theme color is given (ThemeColor::NONE) */
    public const string NONE_COLOR_KEY = '';

    /**
     * @param array<string, string> $themeColors The hex values of the theme colors, keyed by the ThemeColor values,
     *                                           plus the NONE_COLOR_KEY for the color of ThemeColor::NONE
     * @param bool $darkChrome Whether the chrome (eg. the sidebar, the apps bar) is dark
     */
    public function __construct(
        private readonly string $id,
        private readonly string $name,
        private readonly array $themeColors,
        private readonly bool $darkChrome = false,
    ) {
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function hasDarkChrome(): bool
    {
        return $this->darkChrome;
    }

    public function themeColorToHex(?string $themeColorName): string
    {
        $key = $themeColorName ?? self::NONE_COLOR_KEY;
        if (!isset($this->themeColors[$key])) {
            // #777: last resort fallback. Can be read on white, black and light gray backgrounds.
            return strtolower($this->themeColors[ThemeColor::defaultValue() ?? self::NONE_COLOR_KEY] ?? '#777');
        }

        return strtolower($this->themeColors[$key]);
    }

    public function hexToThemeColor(string $hexColor): ?string
    {
        foreach (ThemeColor::values() as $themeColor) {
            if (strtolower($hexColor) === $this->themeColorToHex($themeColor)) {
                return $themeColor;
            }
        }

        return null;
    }
}
