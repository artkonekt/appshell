<?php

declare(strict_types=1);

/**
 * Contains the ThemeComposerTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Illuminate\Support\Facades\Blade;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\ViewComposers\ThemeComposer;

class ThemeComposerTest extends TestCase
{
    protected function tearDown(): void
    {
        ThemeComposer::$forcedTheme = null;

        parent::tearDown();
    }

    /** @test */
    public function the_current_theme_is_injected_into_every_view()
    {
        $this->assertEquals(
            get_class(theme()),
            trim(Blade::render('{{ get_class($theme) }}')),
        );
    }

    /** @test */
    public function the_enforced_theme_is_injected_into_views_if_there_is_one()
    {
        $other = theme() instanceof TridentTheme ? new AppShellTheme() : new TridentTheme();
        ThemeComposer::enforceTheme($other);

        $this->assertEquals(get_class($other), trim(Blade::render('{{ get_class($theme) }}')));
    }
}
