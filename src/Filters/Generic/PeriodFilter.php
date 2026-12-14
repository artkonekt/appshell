<?php

declare(strict_types=1);

/**
 * Contains the PeriodFilter class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-14
 *
 */

namespace Konekt\AppShell\Filters\Generic;

use DatePeriod;
use Illuminate\Database\Eloquent\Builder;
use Konekt\AppShell\Contracts\DescribesCriteria;
use Konekt\AppShell\Contracts\Filter;
use Konekt\AppShell\Filters\Concerns\DoesNotAllowMultipleValues;
use Konekt\AppShell\Filters\Concerns\HasBaseFilterAttributes;
use Konekt\AppShell\Filters\Concerns\HasFieldSetter;
use Konekt\AppShell\Filters\Concerns\HasWidgetType;
use Konekt\AppShell\Filters\Period\PeriodQuery;
use Konekt\AppShell\Filters\Period\PredefinedPeriod;

/**
 * Filters a date(time) field to a period. The options are the predefined periods (eg. "today", "last month"),
 * and by default it also accepts free-form periods (eg. "2025", "2025-09-2025-11", see PeriodQuery)
 */
class PeriodFilter implements Filter, DescribesCriteria
{
    use HasBaseFilterAttributes;
    use HasFieldSetter;
    use HasWidgetType;
    use DoesNotAllowMultipleValues;

    public const string ID = 'period';

    private string $anyLabel;

    private ?string $defaultPeriod = null;

    private bool $acceptsFreeForm = true;

    /**
     * @param string|null $anyLabel The label of the option that means no filtering, eg. "All-time" (the default)
     */
    public function __construct(string $id = self::ID, ?string $label = null, ?string $anyLabel = null)
    {
        $this->id = $id;
        $this->label = $label ?? __('Period');
        $this->anyLabel = $anyLabel ?? __('All-time');
    }

    /**
     * The period to use when the filter is not active (eg. "today"). Its option becomes
     * the one that clears the filter, and it's what datePeriod() returns without a criteria
     */
    public function withDefault(PredefinedPeriod|string $period): static
    {
        $this->defaultPeriod = $period instanceof PredefinedPeriod ? $period->value() : PredefinedPeriod::create($period)->value();

        return $this;
    }

    /** Accept the predefined periods only, not the free-form ones (eg. "2025-09") */
    public function withoutFreeForm(): static
    {
        $this->acceptsFreeForm = false;

        return $this;
    }

    public function defaultPeriod(): ?string
    {
        return $this->defaultPeriod;
    }

    public function acceptsFreeForm(): bool
    {
        return $this->acceptsFreeForm;
    }

    public function possibleValues($context = null): ?array
    {
        $choices = PredefinedPeriod::choices();
        $anyLabel = $this->anyLabel;

        if (null !== $this->defaultPeriod) {
            $anyLabel = $choices[$this->defaultPeriod];
            unset($choices[$this->defaultPeriod]);
        }

        return ['' => $anyLabel] + $choices;
    }

    /** The "any" option is part of the possible values, so that themes don't display an extra empty option */
    public function placeholder(): ?string
    {
        return null;
    }

    /** Whether the criteria is either empty or a period the filter accepts */
    public function accepts(mixed $criteria): bool
    {
        return null === $this->normalize($criteria) || null !== $this->datePeriod($criteria);
    }

    /**
     * Returns the date period of the criteria: the default period if the criteria is empty,
     * and null if there's no default, or the criteria isn't a period the filter accepts
     */
    public function datePeriod(mixed $criteria): ?DatePeriod
    {
        $criteria = $this->normalize($criteria);

        if (null === $criteria) {
            return null === $this->defaultPeriod ? null : PredefinedPeriod::create($this->defaultPeriod)->getDatePeriod();
        }

        if (PredefinedPeriod::has($criteria)) {
            return PredefinedPeriod::create($criteria)->getDatePeriod();
        }

        return $this->acceptsFreeForm ? PeriodQuery::parse($criteria) : null;
    }

    public function describeCriteria(string $criteria): ?string
    {
        if (PredefinedPeriod::has($criteria)) {
            return PredefinedPeriod::create($criteria)->label();
        }

        $period = $this->datePeriod($criteria);

        return null === $period ? null : PeriodQuery::describe($period);
    }

    public function apply(Builder $query, $criteria): Builder
    {
        if (null === $period = $this->datePeriod($criteria)) {
            return $query;
        }

        return $query->whereBetween($this->field(), [$period->getStartDate(), $period->getEndDate()]);
    }

    private function normalize(mixed $criteria): ?string
    {
        if (!is_scalar($criteria)) {
            return null;
        }

        $criteria = trim((string) $criteria);

        return '' === $criteria ? null : $criteria;
    }
}
