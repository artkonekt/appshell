<?php

declare(strict_types=1);

/**
 * Contains the PeriodFilterTest class.
 *
 * @copyright   Copyright (c) 2026 Attila Fulop
 * @author      Attila Fulop
 * @license     MIT
 * @since       2026-12-14
 *
 */

namespace Konekt\AppShell\Tests\Unit\Filters;

use Carbon\Carbon;
use Konekt\AppShell\Filters\Filters;
use Konekt\AppShell\Filters\Generic\PeriodFilter;
use Konekt\AppShell\Filters\Period\PredefinedPeriod;
use Konekt\AppShell\Models\User;
use Konekt\AppShell\Tests\TestCase;
use Konekt\AppShell\Theme\AppShellTheme;
use Konekt\AppShell\Widgets\FilterBar\FilterBarLayout;
use Konekt\AppShell\Widgets\FilterBar\FilterOption;
use Konekt\AppShell\Widgets\FilterSet;
use PHPUnit\Framework\Attributes\Test;

class PeriodFilterTest extends TestCase
{
    private const string URL = 'https://app.test/worklogs';

    public function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-16 14:20:00');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    #[Test] public function it_has_sensible_defaults()
    {
        $filter = new PeriodFilter();

        $this->assertSame('period', $filter->id());
        $this->assertSame('Period', $filter->label());
        $this->assertSame('select', $filter->widgetType());
        $this->assertFalse($filter->allowsMultipleValues());
        $this->assertNull($filter->placeholder());
        $this->assertTrue($filter->acceptsFreeForm());
        $this->assertNull($filter->defaultPeriod());
    }

    #[Test] public function the_options_are_the_predefined_periods_preceded_by_the_any_option()
    {
        $values = (new PeriodFilter(anyLabel: 'Recent 30 days'))->possibleValues();

        $this->assertSame(['' => 'Recent 30 days'] + PredefinedPeriod::choices(), $values);
        $this->assertSame('All-time', (new PeriodFilter())->possibleValues()['']);
    }

    #[Test] public function the_default_period_becomes_the_any_option()
    {
        $values = (new PeriodFilter())->withDefault(PredefinedPeriod::TODAY)->possibleValues();

        $this->assertSame('Today', $values['']);
        $this->assertArrayNotHasKey(PredefinedPeriod::TODAY, $values);
        $this->assertCount(9, $values);
    }

    #[Test] public function it_resolves_predefined_and_free_form_criteria_to_date_periods()
    {
        $filter = new PeriodFilter();

        $this->assertSame('2026-12-15', $filter->datePeriod('yesterday')->getStartDate()->format('Y-m-d'));
        $this->assertSame('2025-09-01', $filter->datePeriod('2025-09-2025-11')->getStartDate()->format('Y-m-d'));
        $this->assertSame('2025-11-30', $filter->datePeriod('2025-09-2025-11')->getEndDate()->format('Y-m-d'));
        $this->assertNull($filter->datePeriod('nonsense'));
        $this->assertNull($filter->datePeriod(null));
        $this->assertNull($filter->datePeriod(['2025']));
    }

    #[Test] public function an_empty_criteria_resolves_to_the_default_period()
    {
        $filter = (new PeriodFilter())->withDefault(PredefinedPeriod::LAST_WORKING_DAY());

        $this->assertSame('2026-12-15', $filter->datePeriod(null)->getStartDate()->format('Y-m-d'));
        $this->assertSame('2026-12-15', $filter->datePeriod('')->getStartDate()->format('Y-m-d'));
    }

    #[Test] public function free_form_periods_can_be_disabled()
    {
        $filter = (new PeriodFilter())->withoutFreeForm();

        $this->assertNull($filter->datePeriod('2025'));
        $this->assertNotNull($filter->datePeriod('today'));
        $this->assertFalse($filter->accepts('2025'));
        $this->assertNull($filter->describeCriteria('2025'));
    }

    #[Test] public function it_tells_whether_it_accepts_a_criteria()
    {
        $filter = new PeriodFilter();

        $this->assertTrue($filter->accepts(null));
        $this->assertTrue($filter->accepts(''));
        $this->assertTrue($filter->accepts('last_month'));
        $this->assertTrue($filter->accepts('2026-11-15-2026-11-30'));
        $this->assertFalse($filter->accepts('2026-13'));
        $this->assertFalse($filter->accepts('last_decade'));
    }

    #[Test] public function it_describes_criteria()
    {
        $filter = new PeriodFilter();

        $this->assertSame('Last Month', $filter->describeCriteria('last_month'));
        $this->assertSame('Sep - Nov 2025', $filter->describeCriteria('2025-09-2025-11'));
        $this->assertNull($filter->describeCriteria('meh'));
    }

    #[Test] public function it_can_be_applied_to_a_query_builder_instance()
    {
        $query = User::query();
        (new PeriodFilter())->setField('created_at')->apply($query, '2025-09');

        $where = $query->getQuery()->wheres[0];
        $this->assertSame('between', $where['type']);
        $this->assertSame('created_at', $where['column']);
        $this->assertSame('2025-09-01 00:00:00', $where['values'][0]->format('Y-m-d H:i:s'));
        $this->assertSame('2025-09-30 23:59:59', $where['values'][1]->format('Y-m-d H:i:s'));
    }

    #[Test] public function applying_an_invalid_criteria_leaves_the_query_untouched()
    {
        $query = User::query();
        (new PeriodFilter())->setField('created_at')->apply($query, 'tomorrow-ish');

        $this->assertEmpty($query->getQuery()->wheres);
    }

    #[Test] public function the_filter_bar_shows_a_free_form_criteria_as_the_selected_option()
    {
        $chip = $this->layoutWithActivePeriod('2025-09-2025-11')->chips()[0];

        $this->assertTrue($chip->isActive);
        $this->assertSame('Sep - Nov 2025', $chip->valueLabel());
        $selected = $chip->selectedOptions();
        $this->assertCount(1, $selected);
        $this->assertSame('2025-09-2025-11', $selected[0]->value);
        $this->assertSame(self::URL . '?period=2025-09-2025-11', $selected[0]->url);
    }

    #[Test] public function the_filter_bar_does_not_add_an_option_for_a_predefined_criteria()
    {
        $chip = $this->layoutWithActivePeriod('last_week')->chips()[0];

        $this->assertCount(9, $chip->options);
        $this->assertSame('Last Week', $chip->valueLabel());
    }

    #[Test] public function the_filter_bar_does_not_add_an_option_for_an_invalid_criteria()
    {
        $chip = $this->layoutWithActivePeriod('2025-13')->chips()[0];

        $this->assertCount(9, $chip->options);
        $this->assertEmpty($chip->selectedOptions());
    }

    #[Test] public function the_any_option_of_the_filter_bar_carries_the_default_periods_label()
    {
        $filters = Filters::make([(new PeriodFilter())->withDefault('today')]);
        $chip = (new FilterBarLayout($filters, self::URL))->chips()[0];

        $this->assertFalse($chip->isActive);
        $this->assertSame('Today', $chip->anyOption->label);
        $this->assertNotContains('Today', array_map(fn (FilterOption $o) => $o->label, $chip->options));
    }

    #[Test] public function the_classic_filter_set_adds_a_free_form_criteria_to_the_options()
    {
        $filters = Filters::make([new PeriodFilter()]);
        $filters->activate('period', '2025-09');

        $html = (new FilterSet(new AppShellTheme(), 'appshell.user.index', $filters))->render();

        $this->assertMatchesRegularExpression('/<option value="2025-09" selected(="selected")?>Sep 2025<\/option>/', $html);
    }

    private function layoutWithActivePeriod(string $criteria): FilterBarLayout
    {
        $filters = Filters::make([new PeriodFilter()]);
        $filters->activate('period', $criteria);

        return new FilterBarLayout($filters, self::URL, ['period' => $criteria]);
    }
}
