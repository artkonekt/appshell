<?php

declare(strict_types=1);

/**
 * Contains the ThemeColorMappingTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\ThemeColor;
use Konekt\AppShell\Theme\TridentTheme;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class ThemeColorMappingTest extends TestCase
{
    public static function themes(): array
    {
        return [
            'appshell' => [AppShellTheme::class, '#f2504a'],
            'trident' => [TridentTheme::class, '#cf5f89'],
        ];
    }

    #[Test]
    #[DataProvider('themes')]
    public function the_none_color_can_be_resolved_without_using_null_as_an_array_offset(string $themeClass): void
    {
        $theme = new $themeClass();

        $deprecations = $this->collectDeprecations(fn () => [
            $theme->themeColorToHex(ThemeColor::NONE),
            $theme->themeColorToHex(null),
            $theme->themeColorToHex('nonexistent'),
            $theme->hexToThemeColor('#123456'),
        ]);

        $this->assertSame([], $deprecations);
        $this->assertEquals('#444444', $theme->themeColorToHex(ThemeColor::NONE));
        $this->assertEquals('#444444', $theme->themeColorToHex('nonexistent'));
    }

    #[Test]
    #[DataProvider('themes')]
    public function named_colors_are_converted_in_both_directions(string $themeClass, string $dangerHex): void
    {
        /** @var Theme $theme */
        $theme = new $themeClass();

        $this->assertEquals($dangerHex, $theme->themeColorToHex(ThemeColor::DANGER));
        $this->assertEquals(ThemeColor::DANGER, $theme->hexToThemeColor(strtoupper($dangerHex)));
        $this->assertNull($theme->hexToThemeColor('#123456'));
    }

    private function collectDeprecations(callable $callback): array
    {
        $deprecations = [];
        set_error_handler(function (int $level, string $message) use (&$deprecations) {
            $deprecations[] = $message;

            return true;
        }, E_DEPRECATED | E_USER_DEPRECATED);

        try {
            $callback();
        } finally {
            restore_error_handler();
        }

        return $deprecations;
    }
}
