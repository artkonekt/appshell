<?php

declare(strict_types=1);

/**
 * Contains the Badge class.
 *
 * @copyright   Copyright (c) 2023 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2023-06-14
 *
 */

namespace Konekt\AppShell\Components;

use Konekt\AppShell\Theme\ThemeColor;

class Badge extends BaseComponent
{
    public bool $classic;

    public function __construct(
        public string $variant = 'primary',
        public ?string $fontSize = null,
        public ?string $color = null,
        bool|int|string $classic = false,
    ) {
        $this->classic = filter_var($classic, FILTER_VALIDATE_BOOLEAN);
    }

    /** The explicit color if given, otherwise the theme's hex color of the semantic variant */
    public function hexColor(): string
    {
        if (null !== $this->color) {
            return $this->color;
        }

        return ThemeColor::has($this->variant) ? theme_color($this->variant) : theme_color(ThemeColor::PRIMARY);
    }

    /**
     * The semantic color of the label chip's dot, if no explicit color was given. The dot gets it
     * via a CSS class, so that it follows the color scheme (unlike a hex value, which is fixed)
     */
    public function dotVariant(): ?string
    {
        if (null !== $this->color) {
            return null;
        }

        return ThemeColor::has($this->variant) ? $this->variant : ThemeColor::PRIMARY;
    }

    /** Inline style for classic badges that have an explicit background color */
    public function classicStyle(): ?string
    {
        if (null === $this->color) {
            return null;
        }

        $textColor = coloring()->needsWhiteText($this->color) ? '#ffffff' : theme_color(ThemeColor::TEXT);

        return "background-color: {$this->color}; color: {$textColor}";
    }
}
