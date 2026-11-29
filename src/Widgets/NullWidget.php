<?php

declare(strict_types=1);

/**
 * Contains the NullWidget class.
 *
 * @copyright   Copyright (c) 2022 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2022-11-23
 *
 */

namespace Konekt\AppShell\Widgets;

use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Contracts\Widget;
use Konekt\AppShell\Widgets\Concerns\HasParent;

class NullWidget implements Widget
{
    use HasParent;

    public static function create(Theme $theme, array $options = []): Widget
    {
        return new self();
    }

    public function render($data = null): string
    {
        return '';
    }
}
