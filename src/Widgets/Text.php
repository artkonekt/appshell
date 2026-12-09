<?php

declare(strict_types=1);

/**
 * Contains the Text class.
 *
 * @copyright   Copyright (c) 2021 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2021-01-09
 *
 */

namespace Konekt\AppShell\Widgets;

use Closure;
use Illuminate\Support\Facades\View;
use InvalidArgumentException;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Contracts\Widget;
use Konekt\AppShell\Theme\ThemeColor;
use Konekt\AppShell\Traits\RendersThemedWidget;
use Konekt\AppShell\Traits\ResolvesSubstitutions;
use Konekt\AppShell\Widgets\Concerns\CalculatesContextualColors;
use Konekt\AppShell\Widgets\Concerns\HasModifier;
use Konekt\AppShell\Widgets\Concerns\HasParent;
use Konekt\AppShell\Widgets\Concerns\SupportsConditionalRendering;
use Konekt\AppShell\Widgets\Dto\ColorAttributes;

class Text implements Widget
{
    use CalculatesContextualColors;
    use RendersThemedWidget;
    use ResolvesSubstitutions;
    use SupportsConditionalRendering;
    use HasModifier;
    use HasParent;

    protected const DEFAULT_WRAP = 'span';

    /** @var array<string, bool> Whether the given text view is the one shipped with AppShell */
    private static array $usesStockView = [];

    protected static $allowedTagAttributes = [
        'class',
        'style',
        'title'
    ];

    /** @var callable */
    private $text;

    private ?string $wrap;

    private array $tagAttributes = [];

    private bool $bold = false;

    private string|Closure $prefix = '';

    private string|Closure $suffix = '';

    private null|array|string $colorDef = null;

    private ?string $hexColor = null;

    private ?string $themeColor = null;

    public function __construct(Theme $theme, callable $text, ?string $wrap = null)
    {
        $this->theme = $theme;
        $this->text = $text;
        $this->wrap = $wrap;
    }

    public static function create(Theme $theme, array $options = []): Text
    {
        $text = self::makeCallable($options['text'] ?? '$model');
        $instance = new static($theme, $text, $options['wrap'] ?? null);

        if (isset($options['modifier'])) {
            $instance->setModifier($options['modifier']);
        }

        if (isset($options['bold'])) {
            $instance->bold = (bool) $options['bold'];
            if ($instance->bold && null === $instance->wrap) {
                $instance->wrap = self::DEFAULT_WRAP;
            }
        }

        if (isset($options['prefix'])) {
            $instance->prefix = is_callable($options['prefix']) ? $options['prefix'] : (string) $options['prefix'];
        }

        if (isset($options['suffix'])) {
            $instance->suffix = is_callable($options['suffix']) ? $options['suffix'] : (string) $options['suffix'];
        }

        $instance->colorDef = $options['color'] ?? null;

        foreach (self::$allowedTagAttributes as $allowedTagAttribute) {
            if (isset($options[$allowedTagAttribute])) {
                $instance->tagAttributes[$allowedTagAttribute] = $options[$allowedTagAttribute];
            }
        }

        $instance->processRenderingConditions($options);

        return $instance;
    }

    public function render($data = null): string
    {
        if ($this->shouldNotRender($data)) {
            return '';
        }

        $text = $this->text;

        $color = $this->parseColorDefinition(
            is_string($this->colorDef) ? $this->resolveSubstitutions($this->colorDef, $data) : $this->colorDef,
            $data,
            ThemeColor::NONE,
            true,
        );

        // Widget instances get reused (eg. for every row of a table), so the
        // per-render values must not be written back to the instance
        $tagAttributes = array_map(fn ($attr) => is_callable($attr) ? $attr($data) : $attr, $this->tagAttributes);
        if (null !== $color->style) {
            $tagAttributes['style'] = ($tagAttributes['style'] ?? '') . $color->style;
        }

        $wrap = $this->wrap;
        if ($color->isNotEmpty() && null === $wrap) {
            $wrap = self::DEFAULT_WRAP;
        }

        $prefix = $this->prefix;
        $suffix = $this->suffix;

        $variables = [
            'text' => $this->modify($text($data, $this)),
            'wrap' => $wrap,
            'tagAttributes' => $tagAttributes,
            'color' => $color,
            'bold' => $this->bold,
            'prefix' => is_callable($prefix) ? $prefix($data) : $this->resolveSubstitutions($prefix, $data),
            'suffix' => is_callable($suffix) ? $suffix($data) : $this->resolveSubstitutions($suffix, $data),
        ];

        if ($this->themeUsesTheStockView()) {
            return self::renderWithoutBlade(...$variables);
        }

        return $this->renderViewFromTheme('text', $variables);
    }

    /**
     * Text is the most frequently rendered widget (a table can easily render thousands of them),
     * so rendering it via Blade has a measurable overhead. When the theme's text view is the one
     * shipped with AppShell (ie. it hasn't been overridden), it gets rendered by plain PHP that
     * produces the exact same output as the stock text.blade.php views.
     */
    private function themeUsesTheStockView(): bool
    {
        $view = $this->theme->viewNamespace() . '::widgets.text';

        return self::$usesStockView[$view] ??= self::resolvesToStockView($view);
    }

    private static function resolvesToStockView(string $view): bool
    {
        try {
            $path = realpath(View::getFinder()->find($view));
        } catch (InvalidArgumentException) {
            return false;
        }

        $resources = dirname(__DIR__) . '/resources';

        return in_array($path, [
            realpath("$resources/views/widgets/text.blade.php"),
            realpath("$resources/themes/trident/views/widgets/text.blade.php"),
        ], true);
    }

    /** Mirrors the stock widgets/text.blade.php views */
    private static function renderWithoutBlade(mixed $text, ?string $wrap, array $tagAttributes, ColorAttributes $color, bool $bold, mixed $prefix, mixed $suffix): string
    {
        if ($bold) {
            $tagAttributes['class'] = trim(($tagAttributes['class'] ?? '') . ' fw-bolder');
        }
        if (!$color->themeColor->isNone()) {
            $tagAttributes['class'] = trim(($tagAttributes['class'] ?? '') . ' text-' . $color->themeColor->value());
        }

        $content = e($prefix) . e($text) . e($suffix);
        if (!$wrap) {
            return $content;
        }

        $result = '<' . e($wrap);
        foreach ($tagAttributes as $key => $value) {
            $result .= ' ' . e($key) . '="' . e($value) . '"';
        }

        return $result . '>' . $content . '</' . e($wrap) . '>';
    }
}
