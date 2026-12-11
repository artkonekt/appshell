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
use Konekt\AppShell\Tests\Dummies\SingleSchemeTridentTheme;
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
        $response->assertSee('<html lang="en" data-trident-scheme="zinc">', false);
    }

    #[Test]
    public function the_trident_layout_uses_the_color_scheme_of_the_users_preference(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new TridentTheme());
        Preferences::set(ColorSchemePreference::KEY, 'slate-blue', $this->adminUser);

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertSee('<html lang="en" data-trident-scheme="slate-blue">', false);
    }

    #[Test]
    public function the_trident_layout_uses_the_logo_that_fits_the_color_scheme(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new TridentTheme());
        Settings::set(UiLogoUriSetting::KEY, '/logo-blue.svg');
        Settings::set(UiLogoUriOnDarkSetting::KEY, '/logo-white.svg');

        // The color scheme dots of the account menu carry the logo of each color scheme (data-logo), hence the src="..." checks
        $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'))
            ->assertSee('src="/logo-blue.svg"', false)
            ->assertDontSee('src="/logo-white.svg"', false)
            ->assertSee('data-logo="/logo-white.svg"', false);

        Preferences::set(ColorSchemePreference::KEY, 'slate-blue', $this->adminUser);
        $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'))
            ->assertSee('src="/logo-white.svg"', false)
            ->assertDontSee('src="/logo-blue.svg"', false);
    }

    #[Test]
    public function the_color_scheme_can_be_saved_alone(): void
    {
        $this->app->instance('appshell.theme', new TwoToneTheme());

        $this->actingAs($this->adminUser)
            ->putJson(route('appshell.preferences.color_scheme'), ['color_scheme' => 'night'])
            ->assertOk()
            ->assertExactJson(['id' => 'night', 'name' => 'Night']);

        $this->assertEquals('night', Preferences::get(ColorSchemePreference::KEY, $this->adminUser));
    }

    #[Test]
    public function only_the_color_schemes_of_the_theme_can_be_saved(): void
    {
        $this->app->instance('appshell.theme', new TwoToneTheme());

        $this->actingAs($this->adminUser)
            ->putJson(route('appshell.preferences.color_scheme'), ['color_scheme' => 'slate-blue'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('color_scheme');

        $this->assertEquals('day', Preferences::get(ColorSchemePreference::KEY, $this->adminUser));
    }

    #[Test]
    public function guests_cannot_save_the_color_scheme(): void
    {
        $this->putJson(route('appshell.preferences.color_scheme'), ['color_scheme' => 'slate-blue'])
            ->assertUnauthorized();
    }

    #[Test]
    public function the_trident_account_menu_has_the_color_scheme_dots_with_the_current_one_selected(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new TridentTheme());
        Preferences::set(ColorSchemePreference::KEY, 'slate-blue', $this->adminUser);

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertSee(sprintf('data-trident-color-scheme-picker="%s"', route('appshell.preferences.color_scheme')), false);
        $response->assertSee('title="Zinc" aria-label="Zinc"' . "\n" . '                aria-pressed="false"', false);
        $response->assertSee('title="Slate blue" aria-label="Slate blue"' . "\n" . '                aria-pressed="true"', false);
        $response->assertSee('data-bs-auto-close="outside"', false);
    }

    #[Test]
    public function the_trident_account_menu_has_no_color_scheme_dots_if_the_theme_has_a_single_color_scheme(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new SingleSchemeTridentTheme());

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertDontSee('data-trident-color-scheme-picker', false);
    }

    #[Test]
    public function the_trident_preferences_page_shows_the_color_schemes_with_their_swatches(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        $this->app->instance('appshell.theme', new TridentTheme());
        ThemeComposer::enforceTheme(new TridentTheme());

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertSee('data-trident-color-scheme-select', false);
        $response->assertSee(sprintf('<input type="hidden" name="preferences[%s]" value="zinc">', ColorSchemePreference::KEY), false);
        $response->assertSee('data-trident-color-scheme-option="zinc"' . "\n" . '                            aria-selected="true"', false);
        $response->assertSee('data-trident-color-scheme-option="slate-blue"' . "\n" . '                            aria-selected="false"', false);
        $response->assertSee('--tr-swatch-from: #0e1c2c; --tr-swatch-to: #29c79c', false);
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
