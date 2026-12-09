<?php

declare(strict_types=1);

/**
 * Contains the AppPlacement enum.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Apps;

/**
 * Where an app shows up in the app bar: among the main apps (primary), or at the
 * bottom of the bar, above the account menu (secondary), eg. the settings app.
 */
enum AppPlacement: string
{
    case Primary = 'primary';
    case Secondary = 'secondary';
}
