<?php

declare(strict_types=1);

/**
 * Contains the Link class.
 *
 * @copyright   Copyright (c) 2021 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2021-01-09
 *
 */

namespace Konekt\AppShell\Widgets;

use Illuminate\Support\Facades\Auth;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Contracts\Widget;
use Konekt\AppShell\Traits\RendersThemedWidget;
use Konekt\AppShell\Traits\ResolvesSubstitutions;
use Konekt\AppShell\Widgets;
use Konekt\AppShell\Widgets\Concerns\HasParent;
use Konekt\AppShell\Widgets\Support\StockView;

class Link implements Widget
{
    use HasParent;
    use RendersThemedWidget;
    use ResolvesSubstitutions;

    protected static $allowedOptions = [
        'onlyIfCan',
        'onlyIf',
    ];

    /** @var callable */
    protected $url;

    protected Text $text;

    protected $options = [];

    private static array $canCache = [];

    public function __construct(Theme $theme, Text $text, callable $url)
    {
        $this->theme = $theme;
        $this->url = $url;
        $this->text = $text;
    }

    public static function create(Theme $theme, array $options = []): Link
    {
        $text = is_array($options['text']) ? $options['text'] : ['text' => $options['text'] ?? null];
        $instance = new static(
            $theme,
            Widgets::make('text', $text, $theme),
            self::makeCallable($options['url'] ?? null),
        );

        foreach (self::$allowedOptions as $allowedOption) {
            if (isset($options[$allowedOption])) {
                $instance->options[$allowedOption] = $options[$allowedOption];
            }
        }

        return $instance;
    }

    public function render($data = null): string
    {
        $url = $this->url;
        $can = $this->can($data);
        $text = $this->text->render($data);
        $url = $can ? $url($data, $this) : null;

        if (StockView::canBypassBlade($this->theme->viewNamespace() . '::widgets.link')) {
            // Mirrors the stock widgets/link.blade.php views
            return $can ? '<a href="' . e($url) . '">' . $text . '</a>' : $text;
        }

        return $this->renderViewFromTheme('link', array_merge($this->options, [
            'can' => $can,
            'text' => $text,
            'url' => $url,
        ]));
    }

    private function can($data): bool
    {
        if (isset($this->options['onlyIf'])) {
            return $this->evaluateOnlyIfCondition($data);
        }

        $permission = $this->options['onlyIfCan'] ?? null;
        if (null === $permission) {
            return true;
        }

        if (!isset(self::$canCache[Auth::user()->id][$permission])) {
            self::$canCache[Auth::user()->id][$permission] = Auth::user()->can($permission);
        }

        return self::$canCache[Auth::user()->id][$permission];
    }

    private function evaluateOnlyIfCondition($data): bool
    {
        $callable = self::makeCallable($this->options['onlyIf']);

        return (bool) $callable($data, $this);
    }
}
