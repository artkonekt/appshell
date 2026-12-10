<?php

declare(strict_types=1);

/**
 * Contains the TwoToneTheme class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Tests\Dummies;

use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Theme\ColorScheme;
use Konekt\AppShell\Theme\IsGenericTheme;
use Konekt\AppShell\Theme\ThemeColor;

/** A theme with two color schemes, using the views of the default AppShell theme */
class TwoToneTheme implements Theme
{
    use IsGenericTheme;

    public const ID = 'two_tone';

    private static string $name = 'Two Tone';

    private static string $viewNamespace = 'appshell';

    private array $layouts = [
        'private' => 'appshell::layouts.default.private',
        'public' => 'appshell::layouts.default.public',
    ];

    protected function defineColorSchemes(): array
    {
        return [
            new ColorScheme('day', 'Day', [
                ThemeColor::PRIMARY => '#FFCC00',
                ThemeColor::DANGER => '#FF0000',
                ColorScheme::NONE_COLOR_KEY => '#333333',
            ]),
            new ColorScheme('night', 'Night', [
                ThemeColor::PRIMARY => '#000033',
                ThemeColor::DANGER => '#990000',
                ColorScheme::NONE_COLOR_KEY => '#CCCCCC',
            ]),
        ];
    }
}
