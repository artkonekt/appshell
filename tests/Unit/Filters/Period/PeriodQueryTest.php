<?php

declare(strict_types=1);

/**
 * Contains the PeriodQueryTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-14
 *
 */

namespace Konekt\AppShell\Tests\Unit\Filters\Period;

use Carbon\Carbon;
use Konekt\AppShell\Filters\Period\PeriodQuery;
use Konekt\AppShell\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class PeriodQueryTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[Test] #[DataProvider('freeFormPeriods')] public function it_parses_free_form_periods(string $query, string $start, string $end, string $description)
    {
        $period = PeriodQuery::parse($query);

        $this->assertSame($start, $period->getStartDate()->format('Y-m-d H:i:s'));
        $this->assertSame($end, $period->getEndDate()->format('Y-m-d H:i:s'));
    }

    #[Test] #[DataProvider('freeFormPeriods')] public function formatting_a_parsed_period_gives_back_the_query(string $query)
    {
        $this->assertSame($query, PeriodQuery::format(PeriodQuery::parse($query)));
    }

    #[Test] #[DataProvider('freeFormPeriods')] public function it_describes_periods_for_humans(string $query, string $start, string $end, string $description)
    {
        $this->assertSame($description, PeriodQuery::describe(PeriodQuery::parse($query)));
    }

    public static function freeFormPeriods(): array
    {
        return [
            'year' => ['2025', '2025-01-01 00:00:00', '2025-12-31 23:59:59', 'Entire 2025'],
            'month' => ['2025-09', '2025-09-01 00:00:00', '2025-09-30 23:59:59', 'Sep 2025'],
            'day' => ['2025-12-12', '2025-12-12 00:00:00', '2025-12-12 23:59:59', 'Dec 12, 2025'],
            'months' => ['2025-09-2025-11', '2025-09-01 00:00:00', '2025-11-30 23:59:59', 'Sep - Nov 2025'],
            'months across years' => ['2025-11-2026-02', '2025-11-01 00:00:00', '2026-02-28 23:59:59', 'Nov 2025 - Feb 2026'],
            'days' => ['2026-11-15-2026-11-30', '2026-11-15 00:00:00', '2026-11-30 23:59:59', 'Nov 15 - Nov 30, 2026'],
            'days across years' => ['2025-12-20-2026-01-10', '2025-12-20 00:00:00', '2026-01-10 23:59:59', 'Dec 20, 2025 - Jan 10, 2026'],
            'leap day' => ['2024-02-29', '2024-02-29 00:00:00', '2024-02-29 23:59:59', 'Feb 29, 2024'],
        ];
    }

    #[Test] #[DataProvider('invalidPeriods')] public function it_returns_null_for_invalid_periods(string $query)
    {
        $this->assertNull(PeriodQuery::parse($query));
    }

    public static function invalidPeriods(): array
    {
        return [
            'empty' => [''],
            'text' => ['yesterday'],
            'short year' => ['25'],
            'month 13' => ['2025-13'],
            'month 0' => ['2025-00'],
            'day 32' => ['2025-01-32'],
            'non-leap feb 29' => ['2025-02-29'],
            'end before start' => ['2025-11-2025-09'],
            'end day before start' => ['2025-11-30-2025-11-15'],
            'trailing junk' => ['2025-09x'],
            'single digit month' => ['2025-9'],
        ];
    }

    #[Test] public function resolve_accepts_predefined_and_free_form_periods()
    {
        Carbon::setTestNow('2026-12-16 14:20:00');

        $this->assertSame('2026-12-16', PeriodQuery::resolve('today')->getStartDate()->format('Y-m-d'));
        $this->assertSame('2025-09-01', PeriodQuery::resolve('2025-09')->getStartDate()->format('Y-m-d'));
        $this->assertNull(PeriodQuery::resolve(null));
        $this->assertNull(PeriodQuery::resolve(''));
        $this->assertNull(PeriodQuery::resolve('whenever'));
    }

    #[Test] public function a_partial_day_range_is_formatted_with_dates()
    {
        $period = new \DatePeriod(Carbon::parse('2026-03-02 00:00:00'), new \DateInterval('P1D'), Carbon::parse('2026-03-31 23:59:59.999999'));

        $this->assertSame('2026-03-02-2026-03-31', PeriodQuery::format($period));
    }
}
