<?php

declare(strict_types=1);

/**
 * Contains the UiLogoUriOnDarkSetting class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-10
 *
 */

namespace Konekt\AppShell\Settings;

use Konekt\AppShell\Traits\AccessesAppShellConfig;
use Konekt\Gears\Contracts\Setting;

/**
 * The logo for color schemes with a dark chrome (eg. a dark sidebar).
 * The regular logo (UiLogoUriSetting) is used if it's empty.
 */
class UiLogoUriOnDarkSetting implements Setting
{
    use AccessesAppShellConfig;

    public const KEY = 'appshell.ui.logo_uri_on_dark';

    public function key()
    {
        return self::KEY;
    }

    public function default()
    {
        return $this->config('ui.logo_uri_on_dark');
    }

    public function isAllowed()
    {
        return true;
    }

    public function options()
    {
        return null;
    }

    public function syncWithConfig()
    {
        return false;
    }
}
