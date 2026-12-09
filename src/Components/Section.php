<?php

declare(strict_types=1);

/**
 * Contains the Section class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Components;

/**
 * A bare, borderless content block with a header (title + actions).
 * It's the lightweight alternative of the card for dashboards and pages
 * where the sections are separated by whitespace instead of boxes.
 */
class Section extends BaseComponent
{
    public function __construct(
        public string $tag = 'section',
    ) {
    }
}
