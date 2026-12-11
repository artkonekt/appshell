<?php

declare(strict_types=1);

/**
 * Contains the AuthViewsTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-11
 *
 */

namespace Konekt\AppShell\Tests\Feature;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Theme\TridentTheme;
use Konekt\AppShell\Themes;
use Konekt\AppShell\ViewComposers\ThemeComposer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * The auth views are meant to be published into the host application (vendor:publish --tag=auth-views),
 * the routes they use are defined by the app (eg. with Laravel UI), so they get mocked here
 */
class AuthViewsTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->group(function () {
            Route::post('/login', fn () => null)->name('login.attempt');
            Route::get('/register', fn () => null)->name('register');
            Route::get('/password/reset', fn () => null)->name('password.request');
            Route::post('/password/email', fn () => null)->name('password.email');
            Route::get('/_test/auth/{view}', fn (string $view) => view("appshell::auth.$view", ['token' => 'the-token', 'email' => 'm@example.com']))
                ->where('view', '.*');
        });
        Route::getRoutes()->refreshNameLookups();
    }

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
    public function the_login_view_renders_the_auth_panel_with_the_errors(string $themeId, string $errorMarkup): void
    {
        $this->useTheme($themeId);

        $this->withErrors(['email' => 'These credentials do not match our records.'])
            ->get('/_test/auth/login')
            ->assertOk()
            ->assertSee('auth-panel', false)
            ->assertSee('action="' . route('login') . '"', false)
            ->assertSee('name="password"', false)
            ->assertSee('href="' . route('password.request') . '"', false)
            ->assertSee($errorMarkup, false)
            ->assertSee('These credentials do not match our records.');
    }

    #[Test] #[DataProvider('themes')]
    public function the_register_view_renders_the_auth_panel(string $themeId): void
    {
        $this->useTheme($themeId);

        $this->get('/_test/auth/register')
            ->assertOk()
            ->assertSee('auth-panel', false)
            ->assertSee('action="' . route('register') . '"', false)
            ->assertSee('name="name"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    #[Test] #[DataProvider('themes')]
    public function the_password_request_view_renders_the_auth_panel_with_the_status(string $themeId): void
    {
        $this->useTheme($themeId);

        $this->withSession(['status' => 'We have emailed your password reset link.'])
            ->get('/_test/auth/passwords.email')
            ->assertOk()
            ->assertSee('auth-panel', false)
            ->assertSee('action="' . route('password.email') . '"', false)
            ->assertSee('We have emailed your password reset link.');
    }

    #[Test] #[DataProvider('themes')]
    public function the_password_reset_view_renders_the_auth_panel(string $themeId): void
    {
        $this->useTheme($themeId);

        $this->get('/_test/auth/passwords.reset')
            ->assertOk()
            ->assertSee('auth-panel', false)
            ->assertSee('value="the-token"', false)
            ->assertSee('value="m@example.com"', false)
            ->assertSee('name="password_confirmation"', false);
    }

    private function useTheme(string $id): void
    {
        // The Trident layouts use the encore() helper, that the host application has to provide
        require_once __DIR__ . '/../Dummies/encore.php';
        $theme = Themes::make($id);
        $this->app->instance('appshell.theme', $theme);
        ThemeComposer::enforceTheme($theme);
    }

    private function withErrors(array $errors): static
    {
        return $this->withSession(['errors' => (new ViewErrorBag())->put('default', new MessageBag($errors))]);
    }
}
