<?php

declare(strict_types=1);

/**
 * Contains the SingleSchemeTridentTheme class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-11
 *
 */

namespace Konekt\AppShell\Tests\Dummies;

use Konekt\AppShell\Theme\ColorScheme;
use Konekt\AppShell\Theme\ThemeColor;
use Konekt\AppShell\Theme\TridentTheme;

/** The Trident theme with a single color scheme */
class SingleSchemeTridentTheme extends TridentTheme
{
    protected function defineColorSchemes(): array
    {
        return [
            new ColorScheme('only', 'Only', [ThemeColor::PRIMARY => '#000033', ColorScheme::NONE_COLOR_KEY => '#333333']),
        ];
    }
}
