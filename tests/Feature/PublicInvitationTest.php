<?php

declare(strict_types=1);

/**
 * Contains the PublicInvitationTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-11
 *
 */

namespace Konekt\AppShell\Tests\Feature;

use Illuminate\Support\Facades\Event;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Models\Invitation;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\Themes;
use Konekt\AppShell\ViewComposers\ThemeComposer;
use Konekt\User\Events\UserInvitationCreated;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class PublicInvitationTest extends TestCase
{
    protected function tearDown(): void
    {
        ThemeComposer::$forcedTheme = null;

        parent::tearDown();
    }

    public static function themes(): array
    {
        return [
            'AppShell' => [AppShellTheme::ID, 'class="invalid-feedback"'],
            'Trident' => [TridentTheme::ID, 'class="auth-error"'],
        ];
    }

    #[Test] #[DataProvider('themes')]
    public function the_invitation_page_renders_the_auth_panel_with_the_signup_form(string $themeId): void
    {
        $this->useTheme($themeId);
        $invitation = $this->createInvitation();

        $this->get(route('appshell.public.invitation.show', $invitation->hash))
            ->assertOk()
            ->assertSee('auth-panel', false)
            ->assertSee('action="' . route('appshell.public.invitation.accept') . '"', false)
            ->assertSee('value="invitee@example.com"', false)
            ->assertSee('name="password_confirmation"', false)
            // The script that removes the fake autocompletion trap input gets rendered by the layout
            ->assertSee("document.getElementById('ooh", false);
    }

    #[Test] #[DataProvider('themes')]
    public function the_validation_errors_are_shown_at_the_fields(string $themeId, string $errorMarkup): void
    {
        $this->useTheme($themeId);
        $invitation = $this->createInvitation();
        $showUrl = route('appshell.public.invitation.show', $invitation->hash);

        $this->from($showUrl)
            ->post(route('appshell.public.invitation.accept'), [
                'hash' => $invitation->hash,
                'name' => 'Invitee',
                'password' => 'secret-password',
                'password_confirmation' => 'another-password',
            ])
            ->assertRedirect($showUrl);

        $this->get($showUrl)
            ->assertOk()
            ->assertSee($errorMarkup, false)
            ->assertSee('aria-describedby="password-error"', false);
    }

    #[Test] #[DataProvider('themes')]
    public function the_completed_page_is_shown_after_accepting_the_invitation(string $themeId): void
    {
        $this->useTheme($themeId);
        $invitation = $this->createInvitation();

        $this->post(route('appshell.public.invitation.accept'), [
            'hash' => $invitation->hash,
            'name' => 'Invitee',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])
            ->assertOk()
            ->assertSee('auth-panel', false)
            ->assertSee('Congrats Invitee', false)
            ->assertSee('href="' . route('login') . '"', false);
    }

    #[Test] #[DataProvider('themes')]
    public function an_expired_invitation_shows_the_message_and_the_link_to_the_login(string $themeId): void
    {
        $this->useTheme($themeId);
        $invitation = $this->createInvitation();
        $invitation->update(['expires_at' => now()->subDay()]);

        $this->get(route('appshell.public.invitation.show', $invitation->hash))
            ->assertOk()
            ->assertSee('auth-panel', false)
            ->assertSee('This invitation has expired and no longer can be used.')
            ->assertDontSee('name="password"', false)
            ->assertSee('href="' . route('login') . '"', false);
    }

    private function useTheme(string $id): Theme
    {
        // The Trident layouts use the encore() helper, that the host application has to provide
        require_once __DIR__ . '/../Dummies/encore.php';
        $theme = Themes::make($id);
        $this->app->instance('appshell.theme', $theme);
        ThemeComposer::enforceTheme($theme);

        return $theme;
    }

    private function createInvitation(): Invitation
    {
        Event::fake([UserInvitationCreated::class]);

        return Invitation::createInvitation('invitee@example.com', 'Invitee', null, [], 3);
    }
}
