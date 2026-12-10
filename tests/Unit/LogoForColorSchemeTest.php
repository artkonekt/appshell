<?php

declare(strict_types=1);

/**
 * Contains the LogoForColorSchemeTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Konekt\AppShell\Settings\UiLogoUriOnDarkSetting;
use Konekt\AppShell\Settings\UiLogoUriSetting;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\ColorScheme;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\Ui\UiConfig;
use Konekt\Gears\Facades\Settings;
use PHPUnit\Framework\Attributes\Test;

class LogoForColorSchemeTest extends TestCase
{
    #[Test]
    public function color_schemes_have_a_light_chrome_by_default(): void
    {
        $this->assertFalse((new ColorScheme('x', 'X', []))->hasDarkChrome());
        $this->assertTrue((new ColorScheme('x', 'X', [], darkChrome: true))->hasDarkChrome());
    }

    #[Test]
    public function the_chrome_of_the_builtin_color_schemes(): void
    {
        $trident = (new TridentTheme())->colorSchemes();

        $this->assertFalse($trident['trident']->hasDarkChrome());
        $this->assertTrue($trident['classic']->hasDarkChrome());
        $this->assertTrue((new AppShellTheme())->defaultColorScheme()->hasDarkChrome());
    }

    #[Test]
    public function the_logo_for_dark_backgrounds_is_used_with_dark_chrome_color_schemes(): void
    {
        Settings::set(UiLogoUriSetting::KEY, '/logo-blue.svg');
        Settings::set(UiLogoUriOnDarkSetting::KEY, '/logo-white.svg');
        $ui = new UiConfig([]);

        $this->assertEquals('/logo-blue.svg', $ui->logoUriFor(new ColorScheme('light', 'Light', [])));
        $this->assertEquals('/logo-white.svg', $ui->logoUriFor(new ColorScheme('dark', 'Dark', [], darkChrome: true)));
    }

    #[Test]
    public function the_regular_logo_is_used_with_dark_chrome_color_schemes_if_there_is_no_logo_for_dark_backgrounds(): void
    {
        Settings::set(UiLogoUriSetting::KEY, '/logo.svg');
        $ui = new UiConfig([]);

        $this->assertEquals('/logo.svg', $ui->logoUriFor(new ColorScheme('dark', 'Dark', [], darkChrome: true)));
    }

    #[Test]
    public function the_logo_for_dark_backgrounds_can_be_set_in_the_config(): void
    {
        config(['konekt.app_shell.ui.logo_uri_on_dark' => '/from-config.svg']);

        $this->assertEquals('/from-config.svg', Settings::get(UiLogoUriOnDarkSetting::KEY));
    }
}
