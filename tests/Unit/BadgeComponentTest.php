<?php

declare(strict_types=1);

/**
 * Contains the BadgeComponentTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-08
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\TridentTheme;

class BadgeComponentTest extends TestCase
{
    /** @test */
    public function trident_renders_the_badge_as_a_label_chip_with_the_variants_theme_color()
    {
        $this->useTheme(new TridentTheme());

        $html = Blade::render('<x-appshell::badge variant="warning">backend</x-appshell::badge>');

        $this->assertStringContainsString('class="label-chip"', $html);
        $this->assertStringNotContainsString('class="badge', $html);
        $this->assertStringContainsString('<i class="label-chip-dot label-chip-dot-warning"></i>', $html);
        $this->assertStringNotContainsString('style=', $html);
        $this->assertStringContainsString('backend</span>', $html);
    }

    /** @test */
    public function trident_label_chip_uses_the_explicit_color_for_the_dot()
    {
        $this->useTheme(new TridentTheme());

        $html = Blade::render('<x-appshell::badge color="#8ee59d">middleware</x-appshell::badge>');

        $this->assertStringContainsString('class="label-chip"', $html);
        $this->assertStringContainsString('style="background-color: #8ee59d"', $html);
    }

    /** @test */
    public function trident_renders_a_classic_badge_when_requested()
    {
        $this->useTheme(new TridentTheme());

        $html = Blade::render('<x-appshell::badge variant="danger" classic="1">urgent</x-appshell::badge>');

        $this->assertStringContainsString('class="badge badge-danger rounded-pill"', $html);
        $this->assertStringNotContainsString('label-chip', $html);
        $this->assertStringNotContainsString('style=', $html);
    }

    /** @test */
    public function classic_false_still_renders_a_label_chip()
    {
        $this->useTheme(new TridentTheme());

        $html = Blade::render('<x-appshell::badge classic="0">nope</x-appshell::badge>');

        $this->assertStringContainsString('class="label-chip"', $html);
    }

    /** @test */
    public function trident_classic_badge_uses_the_explicit_color_as_background_with_readable_text()
    {
        $this->useTheme(new TridentTheme());

        $dark = Blade::render('<x-appshell::badge color="#333333" classic="1">dark</x-appshell::badge>');
        $this->assertStringContainsString('background-color: #333333; color: #ffffff;', $dark);

        $light = Blade::render('<x-appshell::badge color="#f5e663" classic="1">light</x-appshell::badge>');
        $this->assertStringContainsString('background-color: #f5e663; color: #0d1d32;', $light);
    }

    /** @test */
    public function the_default_theme_renders_a_classic_badge_with_optional_explicit_color()
    {
        $this->useTheme(new AppShellTheme());

        $semantic = Blade::render('<x-appshell::badge variant="success">ok</x-appshell::badge>');
        $this->assertStringContainsString('class="badge rounded-pill text-bg-success"', $semantic);

        $colored = Blade::render('<x-appshell::badge color="#333333">custom</x-appshell::badge>');
        $this->assertStringContainsString('class="badge rounded-pill"', $colored);
        $this->assertStringContainsString('background-color: #333333; color: #ffffff;', $colored);
    }

    private function useTheme(Theme $theme): void
    {
        $this->app->instance('appshell.theme', $theme);
    }
}
