<?php

declare(strict_types=1);

/**
 * Contains the TreeBuildersAtBootTest class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-11
 *
 */

namespace Konekt\AppShell\Tests\Feature;

use Illuminate\Cache\Events\CacheHit;
use Illuminate\Cache\Events\CacheMissed;
use Illuminate\Cache\Events\KeyWritten;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Konekt\AppShell\Tests\Dummies\TwoToneTheme;
use Konekt\AppShell\Tests\TestCase;
use LogicException;
use PHPUnit\Framework\Attributes\Test;

/**
 * Apps resolve the tree builders in their service providers' boot method to add their own nodes.
 * The app boots in contexts without a database (eg. `composer install` running `package:discover`),
 * so resolving the builders must neither hit the database, nor the cache, nor resolve the theme
 * (which comes from the settings)
 */
class TreeBuildersAtBootTest extends TestCase
{
    #[Test]
    public function the_preferences_tree_builder_can_be_resolved_without_the_database_the_cache_and_the_theme(): void
    {
        $this->assertNoBootTimeSideEffects(function () {
            $this->app->make('appshell.preferences_tree_builder')->addRootNode('my_app', 'My App', 110);
        });
    }

    #[Test]
    public function the_settings_tree_builder_can_be_resolved_without_the_database_the_cache_and_the_theme(): void
    {
        $this->assertNoBootTimeSideEffects(function () {
            $this->app->make('appshell.settings_tree_builder')->addRootNode('my_app', 'My App', 110);
        });
    }

    #[Test]
    public function the_color_scheme_preference_is_in_the_tree_when_the_tree_gets_used(): void
    {
        $this->app->forgetInstance('appshell.preferences_tree_builder');
        $this->app->instance('appshell.theme', new TwoToneTheme());

        $tree = $this->app->make('appshell.preferences_tree');

        $this->assertNotNull($tree->findNode('appearance', true));
    }

    private function assertNoBootTimeSideEffects(callable $callback): void
    {
        $this->app->forgetInstance('appshell.preferences_tree_builder');
        $this->app->forgetInstance('appshell.settings_tree_builder');
        $this->app->forgetInstance('appshell.theme');
        $this->app->singleton('appshell.theme', fn () => throw new LogicException('The theme must not be resolved when building the tree'));

        $sideEffects = [];
        $isWatching = true;
        DB::listen(function ($query) use (&$sideEffects, &$isWatching) {
            if ($isWatching) {
                $sideEffects[] = "DB query: {$query->sql}";
            }
        });
        Event::listen([CacheHit::class, CacheMissed::class, KeyWritten::class], function ($event) use (&$sideEffects, &$isWatching) {
            if ($isWatching) {
                $sideEffects[] = sprintf('Cache access (%s): %s', class_basename($event), $event->key);
            }
        });

        try {
            $callback();
        } finally {
            $isWatching = false;
        }

        $this->assertEmpty($sideEffects, implode("\n", $sideEffects));
    }
}
