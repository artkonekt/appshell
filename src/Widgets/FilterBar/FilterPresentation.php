<?php

declare(strict_types=1);

/**
 * Contains the FilterPresentation enum.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Widgets\FilterBar;

/**
 * How a single filter appears on a filter bar
 */
enum FilterPresentation: string
{
    /** A search field in the header (text filters) */
    case SEARCH = 'search';

    /** A segmented control (single-select filters with a few short options) */
    case SEGMENTED = 'segmented';

    /** A chip that opens a popover with the options */
    case CHIP = 'chip';
}
