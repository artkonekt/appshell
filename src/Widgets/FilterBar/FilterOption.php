<?php

declare(strict_types=1);

/**
 * Contains the FilterOption class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Widgets\FilterBar;

/**
 * A selectable option of a filter on the filter bar
 */
final class FilterOption
{
    public function __construct(
        public readonly string $value,
        public readonly string $label,
        public readonly bool $isSelected = false,
        /** The URL that activates this option (removes the filter in case of the "any" option) */
        public readonly string $url = '',
        public readonly ?string $group = null,
        /** Whether this option means "no filtering" (eg. "All", "Any status") */
        public readonly bool $isAny = false,
    ) {
    }
}
