<?php

declare(strict_types=1);

/**
 * Contains the PeriodQuery class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-14
 *
 */

namespace Konekt\AppShell\Filters\Period;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use DateInterval;
use DatePeriod;

/**
 * Arbitrary date periods written as text, eg. in a URL:
 *
 * - `2025`: the entire year of 2025
 * - `2025-09`: September 2025
 * - `2025-12-12`: December 12, 2025
 * - `2025-09-2025-11`: September to November 2025
 * - `2026-11-15-2026-11-30`: November 15-30, 2026
 */
final class PeriodQuery
{
    private const string YEAR = '([12][0-9]{3})';
    private const string MONTH = '([01][0-9])';
    private const string DAY = '([0-3][0-9])';

    /** Returns the date period of a predefined period's value (eg. "today") or of a free-form period (eg. "2025-09") */
    public static function resolve(?string $query): ?DatePeriod
    {
        if (null === $query || '' === $query) {
            return null;
        }

        if (PredefinedPeriod::has($query)) {
            return PredefinedPeriod::create($query)->getDatePeriod();
        }

        return self::parse($query);
    }

    /** Returns the date period of a free-form period, or null if it's not a valid one */
    public static function parse(string $query): ?DatePeriod
    {
        $y = self::YEAR;
        $m = self::MONTH;
        $d = self::DAY;

        [$start, $end] = match (1) {
            preg_match("/^$y$/", $query, $p) => [self::date($p[1], 1, 1)?->startOfYear(), self::date($p[1], 1, 1)?->endOfYear()],
            preg_match("/^$y-$m$/", $query, $p) => [self::date($p[1], $p[2], 1)?->startOfMonth(), self::date($p[1], $p[2], 1)?->endOfMonth()],
            preg_match("/^$y-$m-$d$/", $query, $p) => [self::date($p[1], $p[2], $p[3])?->startOfDay(), self::date($p[1], $p[2], $p[3])?->endOfDay()],
            preg_match("/^$y-$m-$y-$m$/", $query, $p) => [self::date($p[1], $p[2], 1)?->startOfMonth(), self::date($p[3], $p[4], 1)?->endOfMonth()],
            preg_match("/^$y-$m-$d-$y-$m-$d$/", $query, $p) => [self::date($p[1], $p[2], $p[3])?->startOfDay(), self::date($p[4], $p[5], $p[6])?->endOfDay()],
            default => [null, null],
        };

        if (null === $start || null === $end || $end->lt($start)) {
            return null;
        }

        return new DatePeriod($start, new DateInterval('P1D'), $end);
    }

    /** Writes the date period as a free-form period, in the shortest form possible (eg. "2025" for an entire year) */
    public static function format(DatePeriod $period): string
    {
        [$start, $end] = self::boundaries($period);

        return match (true) {
            self::isOneYear($start, $end) => $start->format('Y'),
            self::isOneMonth($start, $end) => $start->format('Y-m'),
            self::isOneDay($start, $end) => $start->format('Y-m-d'),
            self::isWholeMonths($start, $end) => $start->format('Y-m') . '-' . $end->format('Y-m'),
            default => $start->format('Y-m-d') . '-' . $end->format('Y-m-d'),
        };
    }

    /** Describes the date period for humans, eg. "Sep - Nov 2025" or "Nov 15 - Nov 30, 2026" */
    public static function describe(DatePeriod $period): string
    {
        [$start, $end] = self::boundaries($period);

        if (self::isOneYear($start, $end)) {
            return __('Entire :year', ['year' => $start->format('Y')]);
        }

        if (self::isOneMonth($start, $end)) {
            return $start->format('M Y');
        }

        if (self::isOneDay($start, $end)) {
            return $start->format('M d, Y');
        }

        if (self::isWholeMonths($start, $end)) {
            return sprintf('%s - %s', $start->format($start->isSameYear($end) ? 'M' : 'M Y'), $end->format('M Y'));
        }

        return sprintf('%s - %s', $start->format($start->isSameYear($end) ? 'M d' : 'M d, Y'), $end->format('M d, Y'));
    }

    /** @return CarbonInterface[] */
    private static function boundaries(DatePeriod $period): array
    {
        return [Carbon::instance($period->getStartDate()), Carbon::instance($period->getEndDate() ?? $period->getStartDate())];
    }

    private static function date(string|int $year, string|int $month, string|int $day): ?Carbon
    {
        if (!checkdate((int) $month, (int) $day, (int) $year)) {
            return null;
        }

        return Carbon::create((int) $year, (int) $month, (int) $day, 0, 0, 0);
    }

    private static function isOneDay(CarbonInterface $start, CarbonInterface $end): bool
    {
        return $start->isStartOfDay() && $end->isEndOfDay() && $start->isSameDay($end);
    }

    private static function isOneMonth(CarbonInterface $start, CarbonInterface $end): bool
    {
        return self::isWholeMonths($start, $end) && $start->isSameMonth($end);
    }

    private static function isOneYear(CarbonInterface $start, CarbonInterface $end): bool
    {
        return $start->eq($start->copy()->startOfYear()) && $end->eq($end->copy()->endOfYear()) && $start->isSameYear($end);
    }

    private static function isWholeMonths(CarbonInterface $start, CarbonInterface $end): bool
    {
        return $start->eq($start->copy()->startOfMonth()) && $end->eq($end->copy()->endOfMonth());
    }
}
