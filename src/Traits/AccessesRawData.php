<?php

declare(strict_types=1);

/**
 * Contains the AccessesRawData trait.
 *
 * @copyright   Copyright (c) 2021 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2021-01-09
 *
 */

namespace Konekt\AppShell\Traits;

use Konekt\AppShell\Widgets\Support\DataPath;

trait AccessesRawData
{
    protected function getRawData($model, string $attributes)
    {
        return DataPath::of($attributes)->walk($model);
    }
}
