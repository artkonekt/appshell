<?php

declare(strict_types=1);

/**
 * Contains the FilterBarLayout class.
 *
 * @copyright   Copyright (c) 2026 Vanilo UG
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-09
 *
 */

namespace Konekt\AppShell\Widgets\FilterBar;

use BackedEnum;
use Illuminate\Support\Arr;
use Konekt\AppShell\Contracts\DescribesCriteria;
use Konekt\AppShell\Contracts\Filter;
use Konekt\AppShell\Filters\Filters;
use Stringable;

/**
 * Decides how each filter of a filter set appears on a filter bar:
 *
 * - The first text filter becomes the search field in the header
 * - The first single-select filter with a few short options becomes a segmented control in the header
 * - Every other filter becomes a chip on the bar below the header; the active chips are always
 *   visible, the inactive ones above the limit go under the "+ Filter" menu
 *
 * Filters can opt in or out of the segmented control with `displayAsSegmented()` and
 * `neverDisplayAsSegmented()` (see the HasSegmentedPreference trait). An explicit opt-in
 * takes precedence over filters that would qualify automatically
 */
final class FilterBarLayout
{
    /** The max number of options (the "any" option excluded) of a segmented control */
    public static int $maxSegments = 4;

    /** The max length of a single option label of a segmented control */
    public static int $maxSegmentLabelLength = 20;

    /** The max length of all option labels of a segmented control, added up */
    public static int $maxSegmentsTotalLength = 48;

    /** The number of chips that are shown before the inactive ones go under the "+ Filter" menu */
    public static int $maxVisibleChips = 3;

    /** Chip popovers with more options than this get a search field */
    public static int $searchFieldThreshold = 8;

    /** Option keys that mean "no filtering" */
    public static array $anyValues = ['', 'any'];

    private ?FilterControl $search = null;

    private ?FilterControl $segmented = null;

    /** @var FilterControl[] */
    private array $chips = [];

    private array $query;

    /** @var array<string, bool|null> The filters' own preference about being displayed as segmented controls */
    private array $segmentedPreferences = [];

    private ?string $preferredSegmentedId = null;

    public function __construct(
        private readonly Filters $filters,
        private readonly string $baseUrl,
        array $query = [],
    ) {
        unset($query['page']);
        $this->query = $query;

        $controls = array_map(fn (Filter $filter) => $this->makeControl($filter), iterator_to_array($filters, false));

        // A filter that explicitly asks for the segmented control gets it, even if an earlier one would qualify
        foreach ($controls as $control) {
            if (true === $this->segmentedPreferences[$control->id] && $this->qualifiesForSegmented($control)) {
                $this->preferredSegmentedId = $control->id;
                break;
            }
        }

        foreach ($controls as $control) {
            $this->place($control);
        }

        $this->distributeChips();
    }

    public function search(): ?FilterControl
    {
        return $this->search;
    }

    public function segmented(): ?FilterControl
    {
        return $this->segmented;
    }

    /** @return FilterControl[] */
    public function chips(): array
    {
        return $this->chips;
    }

    /** @return FilterControl[] */
    public function visibleChips(): array
    {
        return array_values(array_filter($this->chips, fn (FilterControl $chip) => !$chip->isOverflown));
    }

    /** @return FilterControl[] */
    public function overflownChips(): array
    {
        return array_values(array_filter($this->chips, fn (FilterControl $chip) => $chip->isOverflown));
    }

    public function hasHeaderControls(): bool
    {
        return null !== $this->search || null !== $this->segmented;
    }

    public function hasBar(): bool
    {
        return !empty($this->chips);
    }

    public function activeCount(): int
    {
        return count(array_filter(
            [$this->search, $this->segmented, ...$this->chips],
            fn (?FilterControl $control) => $control?->isActive ?? false,
        ));
    }

    public function clearAllUrl(): string
    {
        $query = $this->query;
        foreach ($this->filters as $filter) {
            unset($query[$filter->id()]);
        }

        return $this->url($query);
    }

    private function place(FilterControl $control): void
    {
        if ($control->isText() && null === $this->search) {
            $control->presentation = FilterPresentation::SEARCH;
            $this->search = $control;

            return;
        }

        if (null === $this->segmented && ($this->preferredSegmentedId ?? $control->id) === $control->id && $this->qualifiesForSegmented($control)) {
            $control->presentation = FilterPresentation::SEGMENTED;
            $this->segmented = $control;

            return;
        }

        $control->presentation = FilterPresentation::CHIP;
        $this->chips[] = $control;
    }

    private function distributeChips(): void
    {
        $visible = 0;
        foreach ($this->chips as $chip) {
            if ($chip->isActive || $visible < self::$maxVisibleChips) {
                $visible++;
            } else {
                $chip->isOverflown = true;
            }
        }
    }

    private function qualifiesForSegmented(FilterControl $control): bool
    {
        if (FilterControl::KIND_SELECT !== $control->kind || $control->isGrouped() || empty($control->options)) {
            return false;
        }

        $preference = $this->segmentedPreferences[$control->id] ?? null;
        if (null !== $preference) {
            return $preference;
        }

        if (count($control->options) > self::$maxSegments) {
            return false;
        }

        $total = 0;
        foreach ($control->segments() as $segment) {
            $length = mb_strlen($segment->label);
            if ($length > self::$maxSegmentLabelLength) {
                return false;
            }
            $total += $length;
        }

        return $total <= self::$maxSegmentsTotalLength;
    }

    private function makeControl(Filter $filter): FilterControl
    {
        $id = $filter->id();
        $this->segmentedPreferences[$id] = method_exists($filter, 'segmentedPreference') ? $filter->segmentedPreference() : null;

        $kind = match ($filter->widgetType()) {
            'multiselect' => FilterControl::KIND_MULTISELECT,
            'text' => FilterControl::KIND_TEXT,
            'switch', 'checkbox' => FilterControl::KIND_TOGGLE,
            default => FilterControl::KIND_SELECT,
        };

        $criteria = $this->normalizeCriteria($this->filters->activeOne($id)?->criteria());
        if (FilterControl::KIND_MULTISELECT === $kind && is_string($criteria)) {
            $criteria = [$criteria];
        } elseif (FilterControl::KIND_MULTISELECT !== $kind && is_array($criteria)) {
            $criteria = (string) reset($criteria);
        }

        [$options, $anyOption] = $this->makeOptions($filter, $kind, $criteria);
        if (null !== $anyOption && $anyOption->value === $criteria) {
            $criteria = null; // Eg. ?status=any is the same as no filtering
        }
        $isActive = null !== $criteria;

        if (null !== $anyOption) {
            $anyOption = new FilterOption($anyOption->value, $anyOption->label, !$isActive, $anyOption->url, null, true);
        }

        return new FilterControl(
            id: $id,
            label: $filter->label(),
            kind: $kind,
            isActive: $isActive,
            options: $options,
            anyOption: $anyOption,
            criteria: $criteria,
            searchable: $filter->searchable(),
            placeholder: $filter->placeholder(),
            formAction: $this->baseUrl,
            hiddenFields: $this->hiddenFieldsWithout($id),
            clearUrl: $this->urlWith($id, null),
            toggleUrl: $isActive ? $this->urlWith($id, null) : $this->urlWith($id, '1'),
        );
    }

    /** @return array{0: FilterOption[], 1: ?FilterOption} */
    private function makeOptions(Filter $filter, string $kind, string|array|null $criteria): array
    {
        if (FilterControl::KIND_TEXT === $kind) {
            return [[], null];
        }

        $selected = is_array($criteria) ? $criteria : (null === $criteria ? [] : [$criteria]);
        $options = [];
        $anyOption = null;

        foreach ($filter->possibleValues() ?? [] as $key => $label) {
            if (is_array($label)) {
                foreach ($label as $value => $subLabel) {
                    $options[] = $this->makeOption((string) $value, $subLabel, $selected, $filter->id(), $kind, (string) $key);
                }
                continue;
            }

            $value = (string) $key;
            if (null === $anyOption && in_array($value, self::$anyValues, true)) {
                $anyOption = new FilterOption($value, $this->anyLabel($this->stringify($label), $filter), false, $this->urlWith($filter->id(), null), null, true);
                continue;
            }

            $options[] = $this->makeOption($value, $label, $selected, $filter->id(), $kind);
        }

        // A criteria the filter accepts beyond its options (eg. a free-form period) gets added as the selected option
        if (FilterControl::KIND_SELECT === $kind && is_string($criteria) && $filter instanceof DescribesCriteria
            && !in_array($criteria, array_map(fn (FilterOption $option) => $option->value, $options), true)
            && null !== $label = $filter->describeCriteria($criteria)) {
            $options[] = $this->makeOption($criteria, $label, $selected, $filter->id(), $kind);
        }

        $placeholder = $filter->placeholder();
        if (null === $anyOption && null !== $placeholder && '' !== $placeholder && FilterControl::KIND_SELECT === $kind) {
            $anyOption = new FilterOption('', $placeholder, false, $this->urlWith($filter->id(), null), null, true);
        }

        return [$options, $anyOption];
    }

    private function makeOption(string $value, mixed $label, array $selected, string $id, string $kind, ?string $group = null): FilterOption
    {
        $isSelected = in_array($value, $selected, true);
        $url = FilterControl::KIND_MULTISELECT === $kind ? '' : $this->urlWith($id, $value);

        return new FilterOption($value, $this->stringify($label), $isSelected, $url, $group);
    }

    /** Turns "--Customer--" into "Customer", and falls back to "All" if it'd only repeat the filter's label */
    private function anyLabel(string $label, Filter $filter): string
    {
        $label = trim($label, " -\t\n\r\0\x0B");

        return '' === $label || 0 === strcasecmp($label, $filter->label()) ? __('All') : $label;
    }

    private function normalizeCriteria(mixed $criteria): string|array|null
    {
        if (is_array($criteria)) {
            $values = [];
            foreach ($criteria as $item) {
                $item = $this->normalizeCriteria($item);
                if (is_string($item)) {
                    $values[] = $item;
                }
            }

            return empty($values) ? null : $values;
        }

        $value = match (true) {
            null === $criteria => null,
            is_bool($criteria) => $criteria ? '1' : '0',
            $criteria instanceof BackedEnum => (string) $criteria->value,
            is_object($criteria) && method_exists($criteria, 'value') => (string) $criteria->value(),
            is_scalar($criteria), $criteria instanceof Stringable => (string) $criteria,
            default => null,
        };

        return '' === $value ? null : $value;
    }

    private function stringify(mixed $label): string
    {
        return is_scalar($label) || $label instanceof Stringable ? (string) $label : '';
    }

    private function urlWith(string $id, string|array|null $value): string
    {
        $query = $this->query;
        unset($query[$id]);
        if (null !== $value && '' !== $value && [] !== $value) {
            $query[$id] = $value;
        }

        return $this->url($query);
    }

    private function url(array $query): string
    {
        $queryString = Arr::query($query);
        if ('' === $queryString) {
            return $this->baseUrl;
        }

        return $this->baseUrl . (str_contains($this->baseUrl, '?') ? '&' : '?') . $queryString;
    }

    /** @return array<int, array{0: string, 1: string}> */
    private function hiddenFieldsWithout(string $id): array
    {
        $query = $this->query;
        unset($query[$id]);
        $queryString = Arr::query($query);
        if ('' === $queryString) {
            return [];
        }

        return array_map(function (string $pair) {
            [$name, $value] = array_pad(explode('=', $pair, 2), 2, '');

            return [rawurldecode($name), rawurldecode($value)];
        }, explode('&', $queryString));
    }
}
