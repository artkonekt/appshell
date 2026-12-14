<?php

declare(strict_types=1);

/**
 * Contains the PredefinedPeriodTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-14
 *
 */

namespace Konekt\AppShell\Tests\Unit\Filters\Period;

use Carbon\Carbon;
use DatePeriod;
use Konekt\AppShell\Filters\Period\PeriodQuery;
use Konekt\AppShell\Filters\Period\PredefinedPeriod;
use Konekt\AppShell\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class PredefinedPeriodTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[Test] public function it_has_a_label_for_every_period()
    {
        $choices = PredefinedPeriod::choices();

        $this->assertCount(9, $choices);
        $this->assertSame('Today', $choices[PredefinedPeriod::TODAY]);
        $this->assertSame('Last Working Day', $choices[PredefinedPeriod::LAST_WORKING_DAY]);
    }

    #[Test] #[DataProvider('periods')] public function it_returns_the_date_period_relative_to_the_current_date(string $period, string $start, string $end)
    {
        Carbon::setTestNow('2026-12-16 14:20:00'); // A Wednesday

        $this->assertPeriod($start, $end, PredefinedPeriod::create($period)->getDatePeriod());
    }

    public static function periods(): array
    {
        return [
            [PredefinedPeriod::TODAY, '2026-12-16 00:00:00', '2026-12-16 23:59:59'],
            [PredefinedPeriod::YESTERDAY, '2026-12-15 00:00:00', '2026-12-15 23:59:59'],
            [PredefinedPeriod::CURRENT_MONTH, '2026-12-01 00:00:00', '2026-12-31 23:59:59'],
            [PredefinedPeriod::LAST_MONTH, '2026-11-01 00:00:00', '2026-11-30 23:59:59'],
            [PredefinedPeriod::THIS_WEEK, '2026-12-14 00:00:00', '2026-12-20 23:59:59'],
            [PredefinedPeriod::LAST_WEEK, '2026-12-07 00:00:00', '2026-12-13 23:59:59'],
            [PredefinedPeriod::CURRENT_YEAR, '2026-01-01 00:00:00', '2026-12-31 23:59:59'],
            [PredefinedPeriod::PREVIOUS_YEAR, '2025-01-01 00:00:00', '2025-12-31 23:59:59'],
            [PredefinedPeriod::LAST_WORKING_DAY, '2026-12-15 00:00:00', '2026-12-15 23:59:59'],
        ];
    }

    #[Test] #[DataProvider('lastWorkingDays')] public function the_last_working_day_skips_the_weekend(string $today, string $lastWorkingDay)
    {
        Carbon::setTestNow($today);

        $this->assertPeriod("$lastWorkingDay 00:00:00", "$lastWorkingDay 23:59:59", PredefinedPeriod::LAST_WORKING_DAY()->getDatePeriod());
    }

    public static function lastWorkingDays(): array
    {
        return [
            'tuesday' => ['2021-11-30', '2021-11-29'],
            'monday' => ['2021-12-06', '2021-12-03'],
            'sunday' => ['2021-12-05', '2021-12-03'],
            'saturday' => ['2021-12-04', '2021-12-03'],
        ];
    }

    #[Test] public function the_reverse_lookup_finds_the_predefined_period_of_a_date_period()
    {
        Carbon::setTestNow('2026-12-16 14:20:00');

        $this->assertEquals(PredefinedPeriod::LAST_MONTH(), PredefinedPeriod::reverseLookup(PeriodQuery::parse('2026-11')));
        $this->assertNull(PredefinedPeriod::reverseLookup(PeriodQuery::parse('2026-10')));
    }

    private function assertPeriod(string $start, string $end, DatePeriod $period): void
    {
        $this->assertSame($start, $period->getStartDate()->format('Y-m-d H:i:s'));
        $this->assertSame($end, $period->getEndDate()->format('Y-m-d H:i:s'));
    }
}
