<?php

declare(strict_types=1);

/**
 * Contains the ColorSchemePreferenceTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Tests\Feature;

use Konekt\AppShell\Preferences\ColorSchemePreference;
use Konekt\AppShell\Settings\UiLogoUriOnDarkSetting;
use Konekt\AppShell\Settings\UiLogoUriSetting;
use Konekt\AppShell\Tests\Dummies\TwoToneTheme;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\ViewComposers\ThemeComposer;
use Konekt\Gears\Facades\Preferences;
use Konekt\Gears\Facades\Settings;
use PHPUnit\Framework\Attributes\Test;

class ColorSchemePreferenceTest extends TestCase
{
    protected function tearDown(): void
    {
        ThemeComposer::$forcedTheme = null;

        parent::tearDown();
    }

    #[Test]
    public function the_preferences_page_offers_the_color_schemes_if_the_theme_has_more_than_one(): void
    {
        $this->app->instance('appshell.theme', new TwoToneTheme());

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertSee('Color Scheme');
        $response->assertSee(sprintf('name="preferences[%s]"', ColorSchemePreference::KEY), false);
        $response->assertSee('Night');
    }

    #[Test]
    public function the_preferences_page_has_no_color_scheme_field_if_the_theme_has_a_single_color_scheme(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertDontSee('Color Scheme');
    }

    #[Test]
    public function the_color_scheme_can_be_saved_as_a_preference(): void
    {
        $this->app->instance('appshell.theme', new TwoToneTheme());

        $this->actingAs($this->adminUser)
            ->put(route('appshell.preferences.update'), ['preferences' => [ColorSchemePreference::KEY => 'night']])
            ->assertRedirect(route('appshell.preferences.index'));

        $this->assertEquals('night', Preferences::get(ColorSchemePreference::KEY, $this->adminUser));
        $this->assertEquals('night', theme()->colorScheme()->id());
    }

    #[Test]
    public function the_trident_layout_has_the_color_scheme_attribute(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new TridentTheme());

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertSee('<html lang="en" data-trident-scheme="trident">', false);
    }

    #[Test]
    public function the_trident_layout_uses_the_color_scheme_of_the_users_preference(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new TridentTheme());
        Preferences::set(ColorSchemePreference::KEY, 'classic', $this->adminUser);

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertSee('<html lang="en" data-trident-scheme="classic">', false);
    }

    #[Test]
    public function the_trident_layout_uses_the_logo_that_fits_the_color_scheme(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new TridentTheme());
        Settings::set(UiLogoUriSetting::KEY, '/logo-blue.svg');
        Settings::set(UiLogoUriOnDarkSetting::KEY, '/logo-white.svg');

        $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'))
            ->assertSee('src="/logo-blue.svg"', false)
            ->assertDontSee('/logo-white.svg');

        Preferences::set(ColorSchemePreference::KEY, 'classic', $this->adminUser);
        $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'))
            ->assertSee('src="/logo-white.svg"', false)
            ->assertDontSee('/logo-blue.svg');
    }

    #[Test]
    public function the_public_layout_of_the_appshell_theme_uses_the_logo_for_dark_backgrounds(): void
    {
        Settings::set(UiLogoUriSetting::KEY, '/logo-blue.svg');
        Settings::set(UiLogoUriOnDarkSetting::KEY, '/logo-white.svg');

        $html = view('appshell::layouts.default.public')->render();

        $this->assertStringContainsString('src="/logo-white.svg"', $html);
        $this->assertStringNotContainsString('/logo-blue.svg', $html);
    }
}
