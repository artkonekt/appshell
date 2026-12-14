<?php

declare(strict_types=1);

/**
 * Contains the PredefinedPeriod class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-14
 *
 */

namespace Konekt\AppShell\Filters\Period;

use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use Konekt\Enum\Enum;

/**
 * Periods relative to the current date, like "today" or "last month"
 *
 * @method static static CURRENT_MONTH()
 * @method static static LAST_MONTH()
 * @method static static TODAY()
 * @method static static YESTERDAY()
 * @method static static THIS_WEEK()
 * @method static static LAST_WEEK()
 * @method static static CURRENT_YEAR()
 * @method static static PREVIOUS_YEAR()
 * @method static static LAST_WORKING_DAY()
 */
class PredefinedPeriod extends Enum
{
    public const __DEFAULT = self::CURRENT_MONTH;

    public const CURRENT_MONTH = 'current_month';
    public const LAST_MONTH = 'last_month';
    public const TODAY = 'today';
    public const YESTERDAY = 'yesterday';
    public const THIS_WEEK = 'this_week';
    public const LAST_WEEK = 'last_week';
    public const CURRENT_YEAR = 'current_year';
    public const PREVIOUS_YEAR = 'previous_year';
    public const LAST_WORKING_DAY = 'last_working_day';

    protected static $labels = [];

    /** Returns the predefined period that currently covers exactly the given date period, if any */
    public static function reverseLookup(DatePeriod $period): ?static
    {
        foreach (static::values() as $value) {
            $instance = static::create($value);
            $candidate = $instance->getDatePeriod();
            if ($candidate->getStartDate() == $period->getStartDate() && $candidate->getEndDate() == $period->getEndDate()) {
                return $instance;
            }
        }

        return null;
    }

    public function getDatePeriod(): DatePeriod
    {
        [$start, $end] = match ($this->value()) {
            static::CURRENT_MONTH => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            static::LAST_MONTH => [Carbon::parse('last month')->startOfMonth(), Carbon::parse('last month')->endOfMonth()],
            static::THIS_WEEK => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            static::LAST_WEEK => [Carbon::parse('last week')->startOfWeek(), Carbon::parse('last week')->endOfWeek()],
            static::TODAY => [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()],
            static::YESTERDAY => [Carbon::parse('yesterday')->startOfDay(), Carbon::parse('yesterday')->endOfDay()],
            static::CURRENT_YEAR => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()],
            static::PREVIOUS_YEAR => [Carbon::parse('last year')->startOfYear(), Carbon::parse('last year')->endOfYear()],
            static::LAST_WORKING_DAY => $this->lastWorkingDay(),
            default => throw new \InvalidArgumentException(sprintf('Unknown period `%s`', $this->value())),
        };

        return new DatePeriod($start, new DateInterval('P1D'), $end);
    }

    protected static function boot()
    {
        static::$labels = [
            self::CURRENT_MONTH => __('Current Month'),
            self::LAST_MONTH => __('Last Month'),
            self::TODAY => __('Today'),
            self::YESTERDAY => __('Yesterday'),
            self::THIS_WEEK => __('This Week'),
            self::LAST_WEEK => __('Last Week'),
            self::CURRENT_YEAR => __('Current Year'),
            self::PREVIOUS_YEAR => __('Previous Year'),
            self::LAST_WORKING_DAY => __('Last Working Day'),
        ];
    }

    /** The last weekday before today (Mon-Fri, holidays aren't taken into account) */
    private function lastWorkingDay(): array
    {
        $day = Carbon::parse('yesterday')->startOfDay();
        if ($day->isSunday()) {
            $day->subDays(2);
        } elseif ($day->isSaturday()) {
            $day->subDay();
        }

        return [$day->clone()->startOfDay(), $day->endOfDay()];
    }
}
