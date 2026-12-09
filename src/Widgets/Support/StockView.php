<?php

declare(strict_types=1);

/**
 * Contains the StockView class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Widgets\Support;

use Illuminate\Support\Facades\View;
use InvalidArgumentException;

/**
 * The most frequently used widgets (text, link, multi_text, badge) can be rendered thousands
 * of times on a single page, so rendering them via Blade has a measurable overhead. If the
 * theme's view of such a widget is the one shipped with AppShell (ie. the app hasn't
 * overridden it), the widget renders the same output with plain PHP, bypassing Blade.
 */
final class StockView
{
    private const STOCK = 1;
    private const CUSTOM = 2;
    private const MISSING = 3;

    private static bool $bypassBlade = true;

    /** @var array<string, int> */
    private static array $statuses = [];

    /** Whether the given view is AppShell's own, so that its widget may render it without Blade */
    public static function canBypassBlade(string $view): bool
    {
        return self::$bypassBlade && self::STOCK === self::status($view);
    }

    public static function exists(string $view): bool
    {
        return self::MISSING !== self::status($view);
    }

    /** Eg. for debugging, to see all the widget views in the debugbar */
    public static function disableBladeBypass(): void
    {
        self::$bypassBlade = false;
    }

    public static function enableBladeBypass(): void
    {
        self::$bypassBlade = true;
    }

    /** Needs to be called if the view paths/namespaces get changed at runtime */
    public static function flushCache(): void
    {
        self::$statuses = [];
    }

    private static function status(string $view): int
    {
        return self::$statuses[$view] ??= self::resolve($view);
    }

    private static function resolve(string $view): int
    {
        try {
            $path = realpath(View::getFinder()->find($view));
        } catch (InvalidArgumentException) {
            return self::MISSING;
        }

        $ownResources = realpath(dirname(__DIR__, 2) . '/resources') . DIRECTORY_SEPARATOR;

        return is_string($path) && str_starts_with($path, $ownResources) ? self::STOCK : self::CUSTOM;
    }
}
