<?php

declare(strict_types=1);

/**
 * Contains the AuthField class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-11
 *
 */

namespace Konekt\AppShell\Components;

/**
 * A labelled input with its validation error, for the forms in an AuthPanel.
 * The rest of the attributes (value, required, autocomplete, etc.) are passed to the input.
 * The optional `aside` slot is placed next to the label (eg. a "Forgot your password?" link).
 */
class AuthField extends BaseComponent
{
    public string $id;

    public function __construct(
        public string $name,
        public string $label,
        public string $type = 'text',
        ?string $id = null,
    ) {
        $this->id = $id ?? $name;
    }
}
