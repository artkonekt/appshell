<?php

declare(strict_types=1);

/**
 * Contains the IsGenericTheme trait.
 *
 * @copyright   Copyright (c) 2020 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2020-03-22
 *
 */

namespace Konekt\AppShell\Theme;

use Konekt\AppShell\Exceptions\UnknownLayoutException;

trait IsGenericTheme
{
    /** The array key of the ThemeColor::NONE color, since its `null` value can't be used as an array offset */
    private const string NONE_COLOR_KEY = '';

    public static function getName(): string
    {
        return self::$name;
    }

    public function layout(string $variant): string
    {
        if (!isset($this->layouts[$variant])) {
            throw new UnknownLayoutException(
                sprintf(
                    'Layout variant %s does not exist within the %s theme',
                    $variant,
                    $this->getName()
                )
            );
        }

        return $this->layouts[$variant];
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

    public function viewNamespace(): string
    {
        return self::$viewNamespace;
    }
}
