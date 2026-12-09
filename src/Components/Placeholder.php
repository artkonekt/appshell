<?php

declare(strict_types=1);

/**
 * Contains the Placeholder class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Components;

/**
 * A loading placeholder (skeleton) element, compatible with the Bootstrap 5.3 placeholders.
 * Animate them by adding the `placeholder-glow` or `placeholder-wave` class to a parent.
 *
 * @see https://getbootstrap.com/docs/5.3/components/placeholders/
 */
class Placeholder extends BaseComponent
{
    public const SIZES = ['xs', 'sm', 'lg'];

    /**
     * @param int|string|null $width  1-12: grid column width (`col-N` class), or any CSS width eg. "8rem", "40%"
     * @param string|null $size       xs, sm or lg
     * @param string|null $variant    A theme color (eg. secondary) that renders the placeholder with a `bg-*` class
     */
    public function __construct(
        public int|string|null $width = null,
        public ?string $size = null,
        public ?string $variant = null,
        public string $tag = 'span',
    ) {
    }

    public function columnClass(): ?string
    {
        return $this->isColumnWidth() ? "col-{$this->width}" : null;
    }

    public function sizeClass(): ?string
    {
        return in_array($this->size, self::SIZES, true) ? "placeholder-{$this->size}" : null;
    }

    public function variantClass(): ?string
    {
        return null !== $this->variant && '' !== $this->variant ? "bg-{$this->variant}" : null;
    }

    public function widthStyle(): ?string
    {
        if (null === $this->width || '' === $this->width || $this->isColumnWidth()) {
            return null;
        }

        return 'width: ' . $this->width;
    }

    private function isColumnWidth(): bool
    {
        if (null === $this->width || !is_numeric($this->width)) {
            return false;
        }

        $width = (int) $this->width;

        return (string) $width === (string) $this->width && $width >= 1 && $width <= 12;
    }
}
