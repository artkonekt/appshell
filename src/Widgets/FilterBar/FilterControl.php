<?php

declare(strict_types=1);

/**
 * Contains the FilterControl class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Widgets\FilterBar;

/**
 * A single filter, prepared for rendering on a filter bar
 */
final class FilterControl
{
    public const string KIND_SELECT = 'select';
    public const string KIND_MULTISELECT = 'multiselect';
    public const string KIND_TEXT = 'text';
    public const string KIND_TOGGLE = 'toggle';

    public FilterPresentation $presentation = FilterPresentation::CHIP;

    /** Whether a chip is listed under the "+ Filter" menu instead of being shown */
    public bool $isOverflown = false;

    /**
     * @param FilterOption[] $options The real options (the "any" option excluded)
     * @param array<int, array{0: string, 1: string}> $hiddenFields The other active params, as name/value pairs for forms
     */
    public function __construct(
        public readonly string $id,
        public readonly string $label,
        public readonly string $kind,
        public readonly bool $isActive,
        public readonly array $options,
        public readonly ?FilterOption $anyOption,
        public readonly string|array|null $criteria,
        public readonly bool $searchable,
        public readonly ?string $placeholder,
        public readonly string $formAction,
        public readonly array $hiddenFields,
        public readonly string $clearUrl,
        /** The URL a toggle chip points to */
        public readonly string $toggleUrl = '',
    ) {
    }

    public function isMultiple(): bool
    {
        return self::KIND_MULTISELECT === $this->kind;
    }

    public function isText(): bool
    {
        return self::KIND_TEXT === $this->kind;
    }

    public function isToggle(): bool
    {
        return self::KIND_TOGGLE === $this->kind;
    }

    public function isGrouped(): bool
    {
        foreach ($this->options as $option) {
            if (null !== $option->group) {
                return true;
            }
        }

        return false;
    }

    /** @return array<string, FilterOption[]> Options keyed by their group name ('' for ungrouped ones) */
    public function groupedOptions(): array
    {
        $result = [];
        foreach ($this->options as $option) {
            $result[$option->group ?? ''][] = $option;
        }

        return $result;
    }

    /** @return FilterOption[] */
    public function selectedOptions(): array
    {
        return array_values(array_filter($this->options, fn (FilterOption $option) => $option->isSelected));
    }

    /** The segments of a segmented control: the real options followed by the "any" option */
    public function segments(): array
    {
        $options = $this->options;
        $values = array_map(fn (FilterOption $option) => $option->value, $options);
        sort($values);
        if (['0', '1'] === $values) { // Boolean filters: put "yes" first
            usort($options, fn (FilterOption $a, FilterOption $b) => (int) $b->value <=> (int) $a->value);
        }

        $any = $this->anyOption ?? new FilterOption('', __('All'), !$this->isActive, $this->clearUrl, null, true);
        $options[] = $any;

        return $options;
    }

    /** The text that tells what the active filter is set to (eg. the selected option's label) */
    public function valueLabel(): ?string
    {
        if (!$this->isActive) {
            return null;
        }

        if ($this->isText()) {
            return is_string($this->criteria) ? $this->criteria : null;
        }

        if ($this->isToggle()) {
            return null;
        }

        $selected = $this->selectedOptions();
        if (empty($selected)) {
            return is_array($this->criteria) ? implode(', ', $this->criteria) : $this->criteria;
        }

        $first = $selected[0]->label;

        return 1 === count($selected) ? $first : sprintf('%s +%d', $first, count($selected) - 1);
    }

    /** Whether the chip's popover gets a search field */
    public function hasSearchField(): bool
    {
        return $this->searchable || count($this->options) > FilterBarLayout::$searchFieldThreshold;
    }
}
