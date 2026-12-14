<?php

declare(strict_types=1);

/**
 * Contains the DescribesCriteria interface.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-14
 *
 */

namespace Konekt\AppShell\Contracts;

/**
 * Filters that accept criteria beyond their possible values (eg. a period filter that takes
 * arbitrary dates) can tell how such a criteria is displayed, when it's the active one
 */
interface DescribesCriteria
{
    /** Returns the label of the criteria, or null if the filter doesn't accept it */
    public function describeCriteria(string $criteria): ?string;
}
