<?php

declare(strict_types=1);

/**
 * Contains the SidebarCollapsedPreferenceTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-21
 *
 */

namespace Konekt\AppShell\Tests\Feature;

use Konekt\AppShell\Preferences\SidebarCollapsedPreference;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\ViewComposers\ThemeComposer;
use Konekt\Gears\Facades\Preferences;
use PHPUnit\Framework\Attributes\Test;

class SidebarCollapsedPreferenceTest extends TestCase
{
    protected function tearDown(): void
    {
        ThemeComposer::$forcedTheme = null;

        parent::tearDown();
    }

    #[Test]
    public function the_sidebar_is_not_collapsed_by_default(): void
    {
        $this->assertFalse((bool) Preferences::get(SidebarCollapsedPreference::KEY, $this->adminUser));
    }

    #[Test]
    public function the_sidebar_collapsed_state_can_be_saved(): void
    {
        $this->actingAs($this->adminUser)
            ->putJson(route('appshell.preferences.sidebar'), ['collapsed' => true])
            ->assertOk()
            ->assertExactJson(['collapsed' => true]);

        $this->assertTrue((bool) Preferences::get(SidebarCollapsedPreference::KEY, $this->adminUser));

        $this->actingAs($this->adminUser)
            ->putJson(route('appshell.preferences.sidebar'), ['collapsed' => false])
            ->assertOk()
            ->assertExactJson(['collapsed' => false]);

        $this->assertFalse((bool) Preferences::get(SidebarCollapsedPreference::KEY, $this->adminUser));
    }

    #[Test]
    public function the_sidebar_collapsed_state_must_be_a_boolean(): void
    {
        $this->actingAs($this->adminUser)
            ->putJson(route('appshell.preferences.sidebar'), ['collapsed' => 'nope'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('collapsed');
    }

    #[Test]
    public function guests_cannot_save_the_sidebar_collapsed_state(): void
    {
        $this->putJson(route('appshell.preferences.sidebar'), ['collapsed' => true])
            ->assertUnauthorized();
    }

    #[Test]
    public function the_preferences_page_does_not_offer_the_sidebar_collapsed_preference(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertDontSee(SidebarCollapsedPreference::KEY, false);
    }

    #[Test]
    public function the_trident_layout_has_the_sidebar_collapse_toggle_but_not_the_collapsed_class_by_default(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new TridentTheme());

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertSee('<body class="appshell-layout">', false);
        $response->assertSee(sprintf('data-trident-toggle="sidebar-collapse" data-url="%s"', route('appshell.preferences.sidebar')), false);
    }

    #[Test]
    public function the_trident_layout_has_the_collapsed_class_if_the_user_has_collapsed_the_sidebar(): void
    {
        require_once __DIR__ . '/../Dummies/encore.php';
        ThemeComposer::enforceTheme(new TridentTheme());
        Preferences::set(SidebarCollapsedPreference::KEY, true, $this->adminUser);

        $response = $this->actingAs($this->adminUser)->get(route('appshell.preferences.index'));

        $response->assertStatus(200);
        $response->assertSee('<body class="appshell-layout sidebar-collapsed">', false);
    }
}
