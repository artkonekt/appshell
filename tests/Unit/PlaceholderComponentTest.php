<?php

declare(strict_types=1);

/**
 * Contains the PlaceholderComponentTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\TridentTheme;

class PlaceholderComponentTest extends TestCase
{
    /** @test */
    public function it_renders_a_bootstrap_compatible_placeholder_span()
    {
        $html = trim(Blade::render('<x-appshell::placeholder />'));

        $this->assertEquals('<span class="placeholder" aria-hidden="true"></span>', $html);
    }

    /** @test */
    public function numeric_widths_between_1_and_12_are_rendered_as_grid_column_classes()
    {
        $html = Blade::render('<x-appshell::placeholder width="6" />');

        $this->assertStringContainsString('class="placeholder col-6"', $html);
        $this->assertStringNotContainsString('style=', $html);
    }

    /** @test */
    public function other_widths_are_rendered_as_inline_css_width()
    {
        $html = Blade::render('<x-appshell::placeholder width="8rem" />');

        $this->assertStringContainsString('style="width: 8rem;"', $html);
        $this->assertStringContainsString('class="placeholder"', $html);

        $html = Blade::render('<x-appshell::placeholder width="40" />');
        $this->assertStringContainsString('style="width: 40;"', $html);
        $this->assertStringNotContainsString('col-40', $html);
    }

    /** @test */
    public function it_renders_the_size_and_variant_classes()
    {
        $html = Blade::render('<x-appshell::placeholder width="4" size="lg" variant="secondary" />');

        $this->assertStringContainsString('class="placeholder col-4 placeholder-lg bg-secondary"', $html);
    }

    /** @test */
    public function invalid_sizes_are_ignored()
    {
        $html = Blade::render('<x-appshell::placeholder size="huge" />');

        $this->assertStringContainsString('class="placeholder"', $html);
    }

    /** @test */
    public function the_tag_and_extra_attributes_can_be_specified()
    {
        $html = Blade::render('<x-appshell::placeholder tag="div" class="rounded-circle" style="height: 2rem" />');

        $this->assertStringStartsWith('<div ', trim($html));
        $this->assertStringContainsString('placeholder rounded-circle', $html);
        $this->assertStringContainsString('height: 2rem', $html);
        $this->assertStringEndsWith('</div>', trim($html));
    }

    /** @test */
    public function it_renders_the_same_markup_with_both_themes()
    {
        $this->useTheme(new TridentTheme());
        $trident = Blade::render('<x-appshell::placeholder width="7" size="sm" />');

        $this->useTheme(new AppShellTheme());
        $default = Blade::render('<x-appshell::placeholder width="7" size="sm" />');

        $this->assertEquals($default, $trident);
        $this->assertStringContainsString('class="placeholder col-7 placeholder-sm"', $trident);
    }

    private function useTheme(Theme $theme): void
    {
        $this->app->instance('appshell.theme', $theme);
    }
}
