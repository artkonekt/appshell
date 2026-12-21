<?php

declare(strict_types=1);

/**
 * Contains the SidebarCollapsedPreference class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-21
 *
 */

namespace Konekt\AppShell\Preferences;

use Konekt\Gears\Contracts\Preference;

/**
 * Whether the user has hidden the app menu column of the sidebar on wide screens (Trident theme).
 * The column then shows up when hovering the apps, like on tablets. It is toggled
 * from the sidebar itself, therefore it isn't part of the preferences page.
 */
class SidebarCollapsedPreference implements Preference
{
    public const KEY = 'appshell.ui.sidebar_collapsed';

    public function key()
    {
        return self::KEY;
    }

    public function default()
    {
        return false;
    }

    public function isAllowed()
    {
        return true;
    }

    public function options()
    {
        return [true, false];
    }
}
