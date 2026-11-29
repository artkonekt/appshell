<?php

declare(strict_types=1);

namespace Konekt\AppShell\Widgets\Concerns;

use Konekt\AppShell\Contracts\Widget;

trait HasParent
{
    protected ?Widget $parent = null;

    public function setParent(Widget $parent): void
    {
        $this->parent = $parent;
    }
}
