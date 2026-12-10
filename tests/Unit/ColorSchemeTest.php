<?php

declare(strict_types=1);

/**
 * Contains the ColorSchemeTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Tests\Unit;

use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Preferences\ColorSchemePreference;
use Konekt\AppShell\Tests\Dummies\TwoToneTheme;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\ColorScheme;
use Konekt\AppShell\Theme\IsGenericTheme;
use Konekt\AppShell\Theme\ThemeColor;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\Gears\Facades\Preferences;
use LogicException;
use PHPUnit\Framework\Attributes\Test;

class ColorSchemeTest extends TestCase
{
    protected function tearDown(): void
    {
        TwoToneTheme::setDefaultColorScheme(null);

        parent::tearDown();
    }

    #[Test]
    public function the_builtin_themes_have_a_default_color_scheme(): void
    {
        $this->assertEquals(['appshell'], array_keys((new AppShellTheme())->colorSchemes()));
        $this->assertEquals('appshell', (new AppShellTheme())->defaultColorScheme()->id());
        $this->assertEquals(['trident'], array_keys((new TridentTheme())->colorSchemes()));
        $this->assertEquals('trident', (new TridentTheme())->defaultColorScheme()->id());
    }

    #[Test]
    public function a_color_scheme_converts_theme_colors_in_both_directions(): void
    {
        $scheme = new ColorScheme('sunny', 'Sunny', [
            ThemeColor::WARNING => '#FFAA00',
            ColorScheme::NONE_COLOR_KEY => '#444444',
        ]);

        $this->assertEquals('sunny', $scheme->id());
        $this->assertEquals('Sunny', $scheme->name());
        $this->assertEquals('#ffaa00', $scheme->themeColorToHex(ThemeColor::WARNING));
        $this->assertEquals('#444444', $scheme->themeColorToHex(null));
        $this->assertEquals('#444444', $scheme->themeColorToHex('nonexistent'));
        $this->assertEquals(ThemeColor::WARNING, $scheme->hexToThemeColor('#FFAA00'));
        $this->assertNull($scheme->hexToThemeColor('#123456'));
    }

    #[Test]
    public function the_first_color_scheme_is_the_default(): void
    {
        $theme = new TwoToneTheme();

        $this->assertEquals(['day', 'night'], array_keys($theme->colorSchemes()));
        $this->assertEquals('day', $theme->defaultColorScheme()->id());
    }

    #[Test]
    public function the_default_color_scheme_can_be_set_on_the_theme_class(): void
    {
        TwoToneTheme::setDefaultColorScheme('night');
        $this->app->instance('appshell.theme', new TwoToneTheme());

        $this->assertEquals('night', (new TwoToneTheme())->defaultColorScheme()->id());
        $this->assertEquals('night', (new TwoToneTheme())->colorScheme()->id());
        $this->assertEquals('night', (new ColorSchemePreference())->default());
        $this->assertEquals('trident', (new TridentTheme())->defaultColorScheme()->id());

        TwoToneTheme::setDefaultColorScheme(null);
        $this->assertEquals('day', (new TwoToneTheme())->defaultColorScheme()->id());
    }

    #[Test]
    public function the_users_preference_overrides_the_default_set_on_the_theme_class(): void
    {
        TwoToneTheme::setDefaultColorScheme('night');
        Preferences::set(ColorSchemePreference::KEY, 'day', $this->adminUser);
        $this->actingAs($this->adminUser);

        $this->assertEquals('day', (new TwoToneTheme())->colorScheme()->id());
    }

    #[Test]
    public function setting_a_nonexistent_default_color_scheme_throws_an_exception_when_the_default_is_used(): void
    {
        TwoToneTheme::setDefaultColorScheme('dusk');

        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('`dusk`');
        (new TwoToneTheme())->defaultColorScheme();
    }

    #[Test]
    public function guests_get_the_default_color_scheme(): void
    {
        $theme = new TwoToneTheme();

        $this->assertEquals('day', $theme->colorScheme()->id());
        $this->assertEquals('#ffcc00', $theme->themeColorToHex(ThemeColor::PRIMARY));
    }

    #[Test]
    public function users_get_the_color_scheme_of_their_preference(): void
    {
        $this->app->instance('appshell.theme', new TwoToneTheme());
        Preferences::set(ColorSchemePreference::KEY, 'night', $this->adminUser);
        $this->actingAs($this->adminUser);

        $theme = new TwoToneTheme();

        $this->assertEquals('night', $theme->colorScheme()->id());
        $this->assertEquals('#000033', $theme->themeColorToHex(ThemeColor::PRIMARY));
        $this->assertEquals(ThemeColor::DANGER, $theme->hexToThemeColor('#990000'));
        $this->assertNull($theme->hexToThemeColor('#FF0000'));
    }

    #[Test]
    public function users_without_a_preference_get_the_default_color_scheme(): void
    {
        $this->app->instance('appshell.theme', new TwoToneTheme());
        $this->actingAs($this->normalUser);

        $this->assertEquals('day', (new TwoToneTheme())->colorScheme()->id());
    }

    #[Test]
    public function an_unknown_color_scheme_preference_falls_back_to_the_default(): void
    {
        Preferences::set(ColorSchemePreference::KEY, 'classic', $this->adminUser);
        $this->actingAs($this->adminUser);

        $this->assertEquals('day', (new TwoToneTheme())->colorScheme()->id());
        $this->assertEquals('trident', (new TridentTheme())->colorScheme()->id());
    }

    #[Test]
    public function with_color_scheme_returns_a_copy_that_uses_the_given_color_scheme_regardless_of_the_preference(): void
    {
        Preferences::set(ColorSchemePreference::KEY, 'day', $this->adminUser);
        $this->actingAs($this->adminUser);
        $theme = new TwoToneTheme();

        $night = $theme->withColorScheme('night');

        $this->assertInstanceOf(TwoToneTheme::class, $night);
        $this->assertEquals('night', $night->colorScheme()->id());
        $this->assertEquals('#990000', $night->themeColorToHex(ThemeColor::DANGER));
        $this->assertEquals('day', $theme->colorScheme()->id());
        $this->assertEquals('day', $theme->withColorScheme('nonexistent')->colorScheme()->id());
    }

    #[Test]
    public function the_preference_offers_the_color_schemes_of_the_active_theme(): void
    {
        $this->app->instance('appshell.theme', new TwoToneTheme());

        $preference = new ColorSchemePreference();

        $this->assertEquals(['day' => 'Day', 'night' => 'Night'], $preference->options());
        $this->assertEquals('day', $preference->default());
    }

    #[Test]
    public function a_theme_must_define_at_least_one_color_scheme(): void
    {
        $theme = new class () implements Theme {
            use IsGenericTheme;

            private static string $name = 'Colorless';

            private static string $viewNamespace = 'appshell';

            protected function defineColorSchemes(): array
            {
                return [];
            }
        };

        $this->expectException(LogicException::class);
        $theme->defaultColorScheme();
    }
}
