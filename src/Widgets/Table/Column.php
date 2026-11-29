<?php

declare(strict_types=1);

/**
 * Contains the Column class.
 *
 * @copyright   Copyright (c) 2021 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2021-01-09
 *
 */

namespace Konekt\AppShell\Widgets\Table;

use Illuminate\Support\Str;
use Konekt\AppShell\Contracts\Theme;
use Konekt\AppShell\Contracts\Widget;
use Konekt\AppShell\Traits\AccessesRawData;
use Konekt\AppShell\Widgets;
use Konekt\AppShell\Widgets\Concerns\HasParent;

class Column implements Widget
{
    use AccessesRawData;
    use HasWidgetDefinition;
    use HasParent;
    use HasTableCellAttributes;

    public string $title;

    public string $id;

    public readonly bool $is_hidden;

    private ?Theme $theme = null;

    private ?Widget $preInitializedWidget = null;

    public function __construct(string $id, array $attributes = [], ?Theme $theme = null)
    {
        $this->id = $id;
        $this->title = $attributes['title'] ?? $id;
        $this->theme = $theme;

        $this->parseTableCellAttributes($attributes);
        $this->parseWidgetDefinition($attributes['widget'] ?? null);
        $this->is_hidden = match (isset($attributes['hideIf'])) {
            false => false,
            true => is_callable($attributes['hideIf']) ? call_user_func($attributes['hideIf']) : (bool) $attributes['hideIf'],
        };

        if (null !== $this->widget && !$this->is_hidden) {
            $this->preInitializedWidget = Widgets::make($this->widget, $this->widgetOptions, $this->theme, $this);
        }
    }

    public static function create(Theme $theme, array $options = []): Widget
    {
        return new static($options['id'] ?? Str::ulid()->toBase58(), $options, $theme);
    }

    public function isHidden(): bool
    {
        return $this->is_hidden;
    }

    public function render($data = null): string
    {
        if (null === $this->widget) {
            return (string) $this->getRawData($data, $this->id);
        }

        return ($this->preInitializedWidget ?? Widgets::make($this->widget, $this->widgetOptions, $this->theme, $this))->render($data);
    }
}
