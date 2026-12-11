<?php

declare(strict_types=1);

/**
 * Contains the AuthPanel class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-11
 *
 */

namespace Konekt\AppShell\Components;

/**
 * The content box of the public (guest) pages like login, password reset and invitations
 */
class AuthPanel extends BaseComponent
{
    public function __construct(
        public string $title,
        public ?string $subtitle = null,
    ) {
    }
}
