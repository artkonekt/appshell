<?php

declare(strict_types=1);

/**
 * Contains the Badge class.
 *
 * @copyright   Copyright (c) 2021 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2021-01-10
 *
 */

namespace Konekt\AppShell\Widgets;

use Illuminate\Support\Facades\View;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Contracts\Widget;
use Konekt\AppShell\Theme\ThemeColor;
use Konekt\AppShell\Traits\ResolvesSubstitutions;
use Konekt\AppShell\Widgets;
use Konekt\AppShell\Widgets\Concerns\CalculatesContextualColors;
use Konekt\AppShell\Widgets\Concerns\HasParent;
use Konekt\AppShell\Widgets\Concerns\SupportsConditionalRendering;
use Konekt\AppShell\Widgets\Support\StockView;

class Badge implements Widget
{
    use CalculatesContextualColors;
    use HasParent;
    use ResolvesSubstitutions;
    use SupportsConditionalRendering;

    /** Options that are applied to the chip itself, and must not be passed to the inner text widget */
    private const CHIP_OPTIONS = ['color', 'class', 'style', 'title', 'wrap', 'classic', 'onlyIf', 'onlyIfNot'];

    protected Theme $theme;

    protected array $options;

    public function __construct(Theme $theme, array $options)
    {
        $this->theme = $theme;
        $this->options = $options;
    }

    public static function create(Theme $theme, array $options = []): Widget
    {
        return new static($theme, $options);
    }

    public function render($data = null): string
    {
        if (!$this->isClassic() && StockView::exists($this->chipView())) {
            return $this->renderAsLabelChip($data);
        }

        return Widgets::make('text', $this->calculateAttributes($this->options, $data), $this->theme)
            ->render($data);
    }

    /**
     * Themes that have a `widgets.badge` view (eg. Trident) render the badge as a label
     * chip by default. The `classic` option enforces rendering a "classic" badge
     */
    private function isClassic(): bool
    {
        return filter_var($this->options['classic'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    private function chipView(): string
    {
        return $this->theme->viewNamespace() . '::widgets.badge';
    }

    private function renderAsLabelChip($data = null): string
    {
        $this->processRenderingConditions($this->options);
        if ($this->shouldNotRender($data)) {
            return '';
        }

        $content = Widgets::make('text', array_diff_key($this->options, array_flip(self::CHIP_OPTIONS)), $this->theme)
            ->render($data);

        $tagAttributes = ['class' => trim('label-chip ' . ($this->options['class'] ?? ''))];
        foreach (['style', 'title'] as $attribute) {
            $value = $this->options[$attribute] ?? null;
            $value = is_callable($value) ? $value($data) : $value;
            if (null !== $value && '' !== $value) {
                $tagAttributes[$attribute] = $value;
            }
        }

        $dotColor = $this->dotColor($data);
        if (StockView::canBypassBlade($this->chipView())) {
            return self::renderChipWithoutBlade($content, $dotColor, $tagAttributes);
        }

        return View::make($this->chipView(), [
            'content' => $content,
            'dotColor' => $dotColor,
            'tagAttributes' => $tagAttributes,
        ])->render();
    }

    /** Mirrors the stock widgets/badge.blade.php view of the Trident theme */
    private static function renderChipWithoutBlade(string $content, string $dotColor, array $tagAttributes): string
    {
        $attributes = [];
        foreach ($tagAttributes as $attribute => $value) {
            $attributes[] = $attribute . '="' . e($value) . '"';
        }

        return '<span ' . implode(' ', $attributes) . '><i class="label-chip-dot" style="background-color: ' . e($dotColor) . '"></i>' . $content . "</span>\n";
    }

    private function dotColor($data = null): string
    {
        $text = self::makeCallable($this->options['text'] ?? '$model');
        $colorDef = $this->options['color'] ?? null;
        $color = $this->parseColorDefinition(
            is_string($colorDef) ? $this->resolveSubstitutions($colorDef, $data) : $colorDef,
            $text($data, $this),
            ThemeColor::PRIMARY,
            false,
            $data
        );

        if (!$color->themeColor->isNone()) {
            return $this->theme->themeColorToHex($color->themeColor->value());
        }

        return $color->color ?? $this->theme->themeColorToHex(ThemeColor::PRIMARY);
    }

    private function calculateAttributes(array $options, $data = null): array
    {
        $result = $options;
        unset($result['classic']);
        $result['wrap'] = $options['wrap'] ?? 'span';

        $text = self::makeCallable($options['text'] ?? '$model');
        $prefetchedValue = $text($data, $this);
        $colorDef = $options['color'] ?? null;
        $bgColor = $this->parseColorDefinition(
            is_string($colorDef) ? $this->resolveSubstitutions($colorDef, $data) : $colorDef,
            $prefetchedValue,
            null,
            false,
            $data
        );
        $contextClass = $bgColor->themeColor->isNone() ? '' : 'text-bg-' . $bgColor->themeColor->value();
        $result['class'] = "badge rounded-pill $contextClass " . ($options['class'] ?? '');

        if (null !== $bgColor->style) {
            $result['style'] = $bgColor->style;
        }
        unset($result['color']);

        return $result;
    }
}
