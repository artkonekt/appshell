<?php

declare(strict_types=1);

/**
 * Contains the FilteredList class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Components;

use Konekt\AppShell\Widgets\FilterSet;

/**
 * The part of a list page that gets reloaded when the filters of an async filter set change:
 * the view fragment + its root element. It should contain the filter set, the list and the pagination.
 *
 * @see FilterSet::useAsyncLoader()
 */
class FilteredList extends BaseComponent
{
    public function __construct(
        public string $name = FilterSet::DEFAULT_ASYNC_FRAGMENT,
        public string $tag = 'div',
    ) {
    }
}
